<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Like;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;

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
     * Update the user's profile information (name, username, email, bio, avatar file, cover).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        unset($data['cover'], $data['avatar']);

        // Cover upload
        if ($request->hasFile('cover')) {
            if ($user->cover_path) {
                Storage::disk(photo_disk())->delete($user->cover_path);
            }

            $data['cover_path'] = $request->file('cover')->store('covers', photo_disk());
        }

        $user->fill($data);

        // Avatar upload -> resize/crop 512x512, simpan ke photo_disk()
        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar_path;

            $manager = new ImageManager(new Driver());
            $image = $manager->decodePath($request->file('avatar')->getRealPath());
            $image->cover(512, 512);

            $newPath = 'avatars/'.$user->id.'_'.Str::uuid().'.jpg';
            Storage::disk(photo_disk())->put(
                $newPath,
                $image->encode(new JpegEncoder(quality: 85))->toString()
            );

            $user->avatar_path = $newPath;
            $user->avatar_url = null; // biar upload baru yang dipakai, bukan URL lama

            if ($oldAvatar && $oldAvatar !== $newPath) {
                Storage::disk(photo_disk())->delete($oldAvatar);
            }
        }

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