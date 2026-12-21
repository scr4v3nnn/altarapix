<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->notifications()->paginate(20);
        $items = $notifications->getCollection();

        $actorIds = $items->pluck('data.actor_id')->filter()->unique()->values();
        $photoIds = $items->pluck('data.photo_id')->filter()->unique()->values();

        $actors = User::whereIn('id', $actorIds)->get()->keyBy('id');
        $photos = Photo::whereIn('id', $photoIds)->get()->keyBy('id');

        return view('notifications.index', compact('notifications', 'actors', 'photos'));
    }

    public function open(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        $data = $notification->data;

        if (! empty($data['photo_id'])) {
            $photo = Photo::find($data['photo_id']);
            if ($photo) {
                return redirect()->route('photos.show', $photo);
            }
        }

        if (! empty($data['actor_id'])) {
            $actor = User::find($data['actor_id']);
            if ($actor && $actor->username) {
                return redirect()->route('profile.show', $actor->username);
            }
        }

        return redirect()->route('notifications.index');
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => $request->user()->unreadNotifications()->count(),
        ]);
    }
}
