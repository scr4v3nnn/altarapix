<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\UserFollowed;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, string $username): RedirectResponse
    {
        $target = User::where('username', $username)->firstOrFail();
        $me = $request->user();

        abort_if($me->id === $target->id, 403, 'Tidak bisa mengikuti diri sendiri.');

        if ($me->isFollowing($target)) {
            $me->following()->detach($target->id);

            return back()->with('success', 'Berhenti mengikuti '.$target->name.'.');
        }

        $me->following()->attach($target->id);

        $target->notify(new UserFollowed($me));

        return back()->with('success', 'Sekarang mengikuti '.$target->name.'.');
    }
}
