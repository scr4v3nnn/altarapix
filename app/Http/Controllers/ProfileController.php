<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Like;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form with stats.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->loadCount(['photos', 'likes', 'comments']);

        $totalViews = $user->photos()->sum('views_count');
        $totalLikesReceived = Like::whereHas('photo', fn ($q) => $q->where('user_id', $user->id))->count();

        return view('profile.edit', [
            'user' => $user,
            'totalViews' => (int) $totalViews,
            'totalLikesReceived' => $totalLikesReceived,
        ]);
    }

    /**
     * Update the user's profile information (name, username, bio, avatar URL, cover).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        unset($data['cover']);

        if ($request->hasFile('cover')) {
            if ($user->cover_path) {
                Storage::disk(photo_disk())->delete($user->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('covers', photo_disk());
        }

        $user->fill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
