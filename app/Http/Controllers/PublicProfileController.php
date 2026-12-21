<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    public function show(Request $request, string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $viewer = $request->user();
        $isOwner = $viewer && $viewer->id === $user->id;
        $tab = $isOwner && $request->query('tab') === 'saved' ? 'saved' : 'posts';

        $query = $tab === 'saved'
            ? Photo::query()
                ->whereHas('saves', fn ($q) => $q->where('user_id', $user->id))
                ->visible()
            : $user->photos()->visible();

        $photos = $query
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'photos' => $user->photos()->visible()->count(),
            'followers' => $user->followers()->count(),
            'following' => $user->following()->count(),
            'likes' => Like::whereHas('photo', fn ($q) => $q->where('user_id', $user->id)->where('status', 'visible'))->count(),
            'views' => (int) $user->photos()->visible()->sum('views_count'),
            'saved' => $isOwner ? $user->saves()->whereHas('photo', fn ($q) => $q->where('status', 'visible'))->count() : 0,
        ];

        $isFollowing = $viewer?->isFollowing($user) ?? false;

        return view('profile.show', compact('user', 'photos', 'stats', 'isFollowing', 'isOwner', 'tab'));
    }
}
