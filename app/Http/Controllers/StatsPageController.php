<?php

namespace App\Http\Controllers;

use App\Models\Stat;
use App\Models\KofiStat;

class StatsPageController extends Controller
{
    public function index()
    {
        $stats = Stat::all()
            ->groupBy('category')
            ->map(
                fn($group) =>
                $group->pluck('count', 'event')
            );

        $kofi = KofiStat::first();

        return view('pages.stats', compact('stats', 'kofi'));
    }
}

