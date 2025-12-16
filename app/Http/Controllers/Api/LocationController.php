<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        return response()->json(Location::orderBy('regal')->get());
    }

    public function toggle($id)
    {
        $loc = Location::findOrFail($id);
        $loc->zauzeta = !$loc->zauzeta;
        $loc->save();

        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'naziv' => 'required|string',
            'tip' => 'required|string',
            'regal' => 'required|string',
        ]);

        $loc = Location::create([
            'naziv' => strtoupper($data['naziv']),
            'tip' => $data['tip'],
            'regal' => strtoupper($data['regal']),
            'zauzeta' => false,
        ]);

        return response()->json(['success' => true, 'item' => $loc]);
    }

    public function update(Request $request, $id)
    {
        $loc = Location::findOrFail($id);

        $data = $request->validate([
            'naziv' => 'required|string',
            'tip' => 'required|string',
            'regal' => 'required|string',
            'zauzeta' => 'sometimes|boolean'
        ]);

        $loc->update([
            'naziv' => strtoupper($data['naziv']),
            'tip' => $data['tip'],
            'regal' => strtoupper($data['regal']),
            'zauzeta' => $data['zauzeta'] ?? $loc->zauzeta,
        ]);

        return response()->json(['success' => true, 'item' => $loc]);
    }

    public function destroy($id)
    {
        Location::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
