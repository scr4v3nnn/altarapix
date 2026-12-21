<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $scope = $request->query('scope') === 'following' ? 'following' : 'for_you';
        $user = $request->user();

        $needsLogin = $scope === 'following' && ! $user;

        $photos = null;
        $likedIds = [];
        $savedIds = [];

        if (! $needsLogin) {
            $query = Photo::query()
                ->visible()
                ->with('user', 'airline', 'aircraft', 'airport')
                ->withCount(['likes', 'comments']);

            if ($scope === 'following') {
                $query->whereIn('user_id', $user->following()->pluck('users.id'));
            }

            $photos = $query
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(6)
                ->withQueryString();

            $ids = $photos->pluck('id')->all();

            if ($user) {
                $likedIds = $user->likes()->whereIn('photo_id', $ids)->pluck('photo_id')->all();
                $savedIds = $user->saves()->whereIn('photo_id', $ids)->pluck('photo_id')->all();
            }
        }

        if ($request->boolean('partial') || $request->ajax()) {
            $html = '';

            if ($photos) {
                foreach ($photos as $photo) {
                    $html .= view('feed.partials.item', [
                        'photo' => $photo,
                        'liked' => in_array($photo->id, $likedIds),
                        'saved' => in_array($photo->id, $savedIds),
                    ])->render();
                }
            }

            return response()->json([
                'html' => $html,
                'has_more' => $photos?->hasMorePages() ?? false,
                'next_page' => $photos?->nextPageUrl(),
            ]);
        }

        return view('feed.index', [
            'photos' => $photos,
            'scope' => $scope,
            'needsLogin' => $needsLogin,
            'likedIds' => $likedIds,
            'savedIds' => $savedIds,
        ]);
    }
}
