<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    public function show(Request $request, string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $photos = $user->photos()
            ->visible()
            ->with('user', 'airline', 'aircraft', 'airport')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(12);

        $stats = [
            'photos' => $user->photos()->visible()->count(),
            'followers' => $user->followers()->count(),
            'following' => $user->following()->count(),
            'likes' => Like::whereHas('photo', fn ($q) => $q->where('user_id', $user->id)->where('status', 'visible'))->count(),
            'views' => (int) $user->photos()->visible()->sum('views_count'),
        ];

        $isFollowing = $request->user()?->isFollowing($user) ?? false;

        return view('profile.show', compact('user', 'photos', 'stats', 'isFollowing'));
    }
}
