<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use App\Models\KofiStat;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    // GET – vrati sve statistike
    public function index()
    {
        $stats = Stat::all()
            ->groupBy('category')
            ->map(
                fn($group) =>
                $group->pluck('count', 'event')
            );

        return response()->json($stats);
    }

    // POST – beleži novi događaj
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string',
            'event' => 'required|string',
        ]);

        $stat = Stat::firstOrCreate(
            ['category' => $validated['category'], 'event' => $validated['event']]
        );

        $stat->increment('count');

        return response()->json([
            'category' => $stat->category,
            'event' => $stat->event,
            'count' => $stat->count
        ]);
    }

    // KO-FI statistika
    public function kofi()
    {
        return KofiStat::first();
    }
}

