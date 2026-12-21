<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\StorePhotoRequest;
use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Comment;
use App\Models\Photo;
use App\Notifications\CommentReplied;
use App\Notifications\PhotoCommented;
use App\Notifications\PhotoLiked;
use App\Services\PhotoImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function show(Photo $photo): View
    {
        $photo->load(['user', 'airline', 'aircraft', 'airport', 'likes', 'comments.user', 'reports']);

        $user = Auth::user();
        $isHidden = $photo->status !== 'visible';
        $canViewHidden = $user && ($user->id === $photo->user_id || $user->isAdmin());

        abort_if($isHidden && ! $canViewHidden, 404);

        if (! session()->pull('skip_view_increment', false)) {
            $photo->increment('views_count');
        }

        return view('photos.show', [
            'photo' => $photo,
            'liked' => $photo->isLikedBy($user),
            'reported' => $photo->isReportedBy($user),
            'topLevelComments' => $photo->comments->whereNull('parent_id'),
        ]);
    }

    public function create(): View
    {
        return view('photos.create');
    }

    public function store(StorePhotoRequest $request, PhotoImageService $images): RedirectResponse
    {
        if (! extension_loaded('gd')) {
            return back()
                ->withInput()
                ->with('error', 'Ekstensi GD PHP tidak aktif — jalankan server dengan: PHP_INI_SCAN_DIR=/home/vennn/.local/lib/php/conf.d php artisan serve (atau install permanen: sudo pacman -S php-gd).');
        }

        $paths = $images->store($request->file('image'), $request->user()->name);

        $airline = Airline::firstOrCreate(
            ['name' => trim((string) $request->input('airline'))]
        );

        $aircraft = null;
        if ($type = trim((string) $request->input('aircraft'))) {
            $aircraft = Aircraft::firstOrCreate(['name' => $type]);
        }

        $airport = null;
        if ($name = trim((string) $request->input('airport'))) {
            $airport = Airport::firstOrCreate(
                ['name' => $name],
                ['iata' => null, 'icao' => null, 'latitude' => null, 'longitude' => null]
            );
        }

        $photo = $request->user()->photos()->create([
            'airline_id' => $airline->id,
            'aircraft_id' => $aircraft?->id,
            'airport_id' => $airport?->id,
            'registration' => $request->filled('registration')
                ? strtoupper(trim((string) $request->input('registration')))
                : null,
            'image_path' => $paths['image_path'],
            'feed_path' => $paths['feed_path'],
            'thumbnail_path' => $paths['thumbnail_path'],
            'status' => 'visible',
            'taken_at' => $request->input('taken_at'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('photos.show', $photo)->with('success', 'Foto berhasil diunggah dan langsung tayang.');
    }

    public function like(Photo $photo): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        $existing = $photo->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
            $message = 'Like dibatalkan.';
        } else {
            $photo->likes()->create(['user_id' => $user->id]);
            $liked = true;
            $message = 'Foto disukai.';

            $owner = $photo->user;
            if ($owner && $owner->id !== $user->id) {
                $owner->notify(new PhotoLiked($user, $photo));
            }
        }

        if (request()->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $photo->likes()->count(),
            ]);
        }

        return back()->with('success', $message)->with('skip_view_increment', true);
    }

    public function comment(Photo $photo, StoreCommentRequest $request): RedirectResponse|JsonResponse
    {
        $parent = $request->filled('parent_id')
            ? Comment::find((int) $request->input('parent_id'))
            : null;

        // Enforce 1-level reply within the same photo.
        abort_if($parent && ($parent->photo_id !== $photo->id || $parent->parent_id !== null), 404);

        $actor = Auth::user();

        $comment = $photo->comments()->create([
            'user_id' => $actor->id,
            'parent_id' => $parent?->id,
            'body' => $request->input('body'),
        ]);

        if ($parent) {
            $parentAuthor = $parent->user;
            if ($parentAuthor && $parentAuthor->id !== $actor->id) {
                $parentAuthor->notify(new CommentReplied($actor, $photo, $comment));
            }
        } else {
            $photoOwner = $photo->user;
            if ($photoOwner && $photoOwner->id !== $actor->id) {
                $photoOwner->notify(new PhotoCommented($actor, $photo, $comment));
            }
        }

        if ($request->expectsJson()) {
            $photo->load(['comments.user']);

            return response()->json([
                'ok' => true,
                'comments_count' => $photo->comments->count(),
                'html' => view('photos.partials.comments-sheet', ['photo' => $photo])->render(),
            ]);
        }

        return back()->with('success', 'Komentar ditambahkan.')->with('skip_view_increment', true);
    }

    public function comments(Photo $photo): JsonResponse
    {
        $user = Auth::user();
        $isHidden = $photo->status !== 'visible';
        $canViewHidden = $user && ($user->id === $photo->user_id || $user->isAdmin());

        abort_if($isHidden && ! $canViewHidden, 404);

        $photo->load(['comments.user']);

        return response()->json([
            'comments_count' => $photo->comments->count(),
            'html' => view('photos.partials.comments-sheet', ['photo' => $photo])->render(),
        ]);
    }

    public function save(Photo $photo): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        $existing = $photo->saves()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $saved = false;
        } else {
            $photo->saves()->create(['user_id' => $user->id]);
            $saved = true;
        }

        if (request()->expectsJson()) {
            return response()->json(['saved' => $saved]);
        }

        return back()->with('success', $saved ? 'Foto disimpan.' : 'Simpan dibatalkan.')->with('skip_view_increment', true);
    }

    public function report(Photo $photo): RedirectResponse
    {
        $user = Auth::user();

        if ($photo->reports()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Anda sudah melaporkan foto ini.')->with('skip_view_increment', true);
        }

        $photo->reports()->create(['user_id' => $user->id]);

        if ($photo->reports()->count() >= 3) {
            $photo->update(['status' => 'hidden']);

            return back()->with('error', 'Foto disembunyikan otomatis setelah 3 laporan.')->with('skip_view_increment', true);
        }

        return back()->with('success', 'Laporan terkirim. Terima kasih.')->with('skip_view_increment', true);
    }
}
