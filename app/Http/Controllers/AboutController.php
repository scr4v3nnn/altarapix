<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $stats = Cache::remember('about:stats', 300, function () {
            return [
                'photos' => Photo::where('status', 'visible')->count(),
                'spotters' => User::count(),
                'airlines' => Airline::count(),
                'airports' => Airport::count(),
            ];
        });

        return view('about', compact('stats'));
    }
}
