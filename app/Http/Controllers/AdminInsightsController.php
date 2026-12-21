<?php

namespace App\Http\Controllers;

use App\Models\NotFoundLog;
use App\Models\Photo;
use App\Models\SearchLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminInsightsController extends Controller
{
    public function index(Request $request): View
    {
        $range = in_array($request->query('range'), ['7', '30', 'all'], true)
            ? $request->query('range')
            : '30';

        $since = match ($range) {
            '7' => now()->subDays(7),
            'all' => null,
            default => now()->subDays(30),
        };

        $searchesQuery = SearchLog::query()->when($since, fn ($q) => $q->where('created_at', '>=', $since));

        $searches = (clone $searchesQuery)
            ->select(
                'query',
                DB::raw('COUNT(*) as searches'),
                DB::raw('SUM(CASE WHEN results_count = 0 THEN 1 ELSE 0 END) as empty_searches'),
                DB::raw('MAX(created_at) as last_searched_at'),
            )
            ->groupBy('query')
            ->orderByDesc('searches')
            ->limit(100)
            ->get();

        $emptySearches = $searches
            ->filter(fn ($s) => (int) $s->empty_searches > 0)
            ->sortByDesc('empty_searches')
            ->take(10)
            ->values();

        $notFoundsQuery = NotFoundLog::query()->when($since, fn ($q) => $q->where('last_seen_at', '>=', $since));

        $notFounds = (clone $notFoundsQuery)
            ->orderByDesc('hits')
            ->orderByDesc('last_seen_at')
            ->limit(100)
            ->get();

        $stats = [
            'search_total' => (clone $searchesQuery)->count(),
            'not_found_total' => (int) (clone $notFoundsQuery)->sum('hits'),
            'users' => User::count(),
            'photos' => Photo::count(),
            'views' => (int) Photo::sum('views_count'),
            'photos_week' => Photo::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.insights', compact('searches', 'emptySearches', 'notFounds', 'range', 'stats'));
    }

    public function reset(Request $request): RedirectResponse
    {
        $type = $request->input('type');

        if ($type === 'search') {
            SearchLog::query()->delete();

            return back()->with('success', 'Log pencarian direset.');
        }

        if ($type === 'notfound') {
            NotFoundLog::query()->delete();

            return back()->with('success', 'Log 404 direset.');
        }

        if ($type === 'all') {
            SearchLog::query()->delete();
            NotFoundLog::query()->delete();

            return back()->with('success', 'Semua log direset.');
        }

        return back();
    }
}
