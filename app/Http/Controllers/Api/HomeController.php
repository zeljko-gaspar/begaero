<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FlightImport;
use App\Models\FlightAnnouncementExport;

class HomeController extends Controller
{
    public function imports()
    {
        $flights = FlightImport::with('ulds')
            ->orderByDesc('arrival_time')
            ->get();

        return response()->json($flights);
    }

    public function exports()
    {
        $flights = FlightAnnouncementExport::with('awbs')
            ->orderByDesc('time')
            ->get();

        return response()->json($flights);
    }
}
