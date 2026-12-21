<?php

namespace App\Http\Controllers;

use App\Models\Aircraft;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExploreController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab') === 'people' ? 'people' : 'photos';
        $q = trim((string) $request->query('q'));
        $viewer = $request->user();

        $photos = null;
        $people = null;
        $filters = [];
        $sort = 'latest';
        $followingIds = [];

        if ($tab === 'photos') {
            $airlineId = $request->integer('airline') ?: null;
            $airportId = $request->integer('airport') ?: null;
            $aircraftId = $request->integer('aircraft') ?: null;
            $sort = $request->query('sort') === 'popular' ? 'popular' : 'latest';

            $filters = [
                'airlines' => Airline::orderBy('name')->get(['id', 'name']),
                'airports' => Airport::orderBy('name')->get(['id', 'name', 'iata']),
                'aircrafts' => Aircraft::orderBy('name')->get(['id', 'name']),
            ];

            $photos = Photo::query()
                ->visible()
                ->with('user', 'airline', 'aircraft', 'airport')
                ->withCount(['likes', 'comments'])
                ->when($airlineId, fn ($q2) => $q2->where('airline_id', $airlineId))
                ->when($airportId, fn ($q2) => $q2->where('airport_id', $airportId))
                ->when($aircraftId, fn ($q2) => $q2->where('aircraft_id', $aircraftId))
                ->when($sort === 'popular', function ($q2) {
                    $q2->orderByRaw('(likes_count + comments_count) DESC')->orderByDesc('views_count');
                }, fn ($q2) => $q2->orderByDesc('created_at'))
                ->paginate(12)
                ->withQueryString();
        } else {
            $needle = ltrim($q, '@');

            $peopleQuery = User::query()
                ->when($viewer && $needle === '', fn ($q2) => $q2->where('id', '!=', $viewer->id))
                ->when($needle !== '', function ($q2) use ($needle) {
                    $q2->where(function ($q3) use ($needle) {
                        $q3->where('username', 'like', "%{$needle}%")
                            ->orWhere('name', 'like', "%{$needle}%");
                    });
                });

            // "Who to follow": logged in, no search → only spotters not followed yet.
            if ($viewer && $needle === '') {
                $peopleQuery->whereNotIn('id', $viewer->following()->pluck('users.id'));
            }

            $people = $peopleQuery
                ->withCount(['followers', 'photos' => fn ($p) => $p->where('status', 'visible')])
                ->orderByDesc('followers_count')
                ->orderByDesc('photos_count')
                ->orderBy('name')
                ->paginate(12)
                ->withQueryString();

            $followingIds = $viewer?->following()->pluck('users.id')->all() ?? [];
        }

        return view('explore.index', compact('tab', 'q', 'photos', 'people', 'filters', 'sort', 'followingIds'));
    }
}
