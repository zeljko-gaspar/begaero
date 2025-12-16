<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FlightImport;

class FlightImportController extends Controller
{
    public function index()
    {
        return FlightImport::with('ulds')->orderBy('id', 'desc')->get();
    }

    public function show($id)
    {
        return FlightImport::with('ulds')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'flight_number' => 'required|string',
            'arrival_time' => 'required|string',
            'origin' => 'required|string',
            'total_awb' => 'nullable|integer',
            'total_pcs' => 'nullable|integer',
            'total_weight' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'uld_types' => 'array'
        ]);

        $flight = FlightImport::updateOrCreate(
            ['id' => $request->id],
            $request->except(['uld_types'])
        );

        // update ULDs
        $flight->ulds()->delete();

        foreach ($request->uld_types as $u) {
            $parts = explode(" x", $u);
            $type = $parts[0];
            $qty = isset($parts[1]) ? intval($parts[1]) : 1;

            $flight->ulds()->create([
                'type' => $type,
                'quantity' => $qty
            ]);
        }

        return response()->json(['status' => 'saved']);
    }

    public function destroy($id)
    {
        FlightImport::findOrFail($id)->delete();
        return response()->json(['status' => 'deleted']);
    }

    public function complete($id)
    {
        $f = FlightImport::findOrFail($id);
        $f->completed = true;
        $f->save();

        return response()->json(['status' => 'completed']);
    }

    public function clear()
    {
        FlightImport::with('ulds')->get()->each(function ($flight) {
            $flight->ulds()->delete();
            $flight->delete();
        });

        return response()->json(['status' => 'cleared']);
    }
}

