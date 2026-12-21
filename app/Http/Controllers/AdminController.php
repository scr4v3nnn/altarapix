<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Photo;
use App\Models\Report;
use App\Models\User;
use App\Notifications\PhotoRemoved;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $tab = in_array($request->query('tab'), ['visible', 'hidden', 'reported'], true)
            ? $request->query('tab')
            : 'all';
        $q = trim((string) $request->query('q'));
        $sort = in_array($request->query('sort'), ['reports', 'popular', 'oldest'], true)
            ? $request->query('sort')
            : 'latest';

        $query = Photo::query()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments', 'reports']);

        if ($tab === 'visible') {
            $query->where('status', 'visible');
        } elseif ($tab === 'hidden') {
            $query->where('status', 'hidden');
        } elseif ($tab === 'reported') {
            $query->whereHas('reports');
        }

        if ($q !== '') {
            $like = '%'.$q.'%';
            $query->where(function ($sub) use ($like) {
                $sub->where('registration', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u
                        ->where('name', 'like', $like)
                        ->orWhere('username', 'like', $like))
                    ->orWhereHas('airline', fn ($a) => $a->where('name', 'like', $like));
            });
        }

        match ($sort) {
            'reports' => $query->orderByDesc('reports_count')->orderByDesc('created_at'),
            'popular' => $query->orderByDesc('likes_count')->orderByDesc('views_count'),
            'oldest' => $query->orderBy('created_at'),
            default => $query->orderByDesc('created_at'),
        };

        $photos = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => Photo::count(),
            'visible' => Photo::where('status', 'visible')->count(),
            'hidden' => Photo::where('status', 'hidden')->count(),
            'reported' => Photo::whereHas('reports')->count(),
            'reports' => Report::count(),
            'users' => User::count(),
            'week' => Photo::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.index', compact('photos', 'tab', 'q', 'sort', 'stats'));
    }

    public function hide(Photo $photo): RedirectResponse
    {
        $photo->update(['status' => 'hidden']);

        return back()->with('success', 'Foto disembunyikan (hidden).');
    }

    public function unhide(Photo $photo): RedirectResponse
    {
        $photo->update(['status' => 'visible']);
        $photo->reports()->delete();

        return back()->with('success', 'Foto di-unhide, tayang kembali, dan laporannya dibersihkan.');
    }

    public function destroy(Request $request, Photo $photo): RedirectResponse
    {
        $reason = trim((string) $request->input('reason')) ?: 'Melanggar pedoman komunitas';
        $registration = $photo->registration;
        $uploader = $photo->user;

        $this->deleteFiles($photo);
        $photo->delete();

        if ($uploader && $uploader->id !== $request->user()->id) {
            $uploader->notify(new PhotoRemoved($registration, $reason));
        }

        return back()->with('success', 'Foto dihapus permanen.');
    }

    public function comments(): View
    {
        $comments = Comment::query()
            ->with(['user', 'photo'])
            ->latest()
            ->paginate(30);

        return view('admin.comments', compact('comments'));
    }

    public function destroyComment(Comment $comment): RedirectResponse
    {
        // Remove replies first (in case the FK is not cascading).
        Comment::where('parent_id', $comment->id)->delete();
        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

    public function users(): View
    {
        $users = User::query()
            ->withCount(['photos', 'followers'])
            ->orderByDesc('photos_count')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Nggak bisa mengubah role diri sendiri.');
        }

        if ($user->isAdmin()) {
            if (User::where('role', 'admin')->count() <= 1) {
                return back()->with('error', 'Minimal harus ada satu admin.');
            }

            $user->role = 'user';
            $user->save();

            return back()->with('success', $user->name.' sekarang user biasa.');
        }

        $user->role = 'admin';
        $user->save();

        return back()->with('success', $user->name.' sekarang admin.');
    }

    private function deleteFiles(Photo $photo): void
    {
        $disk = Storage::disk(photo_disk());

        foreach (array_filter([$photo->image_path, $photo->thumbnail_path, $photo->feed_path]) as $path) {
            $disk->delete($path);
        }
    }
}
