<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FlightAnnouncementExport;

class FlightAnnouncementExportController extends Controller
{
    // GET: /api/flight-announcements-export
    public function index()
    {
        $flights = FlightAnnouncementExport::with('awbs')->orderBy('date', 'desc')->get();
        return response()->json($flights);
    }

    // POST: /api/flight-announcements-export
    public function store(Request $request)
    {
        $data = $request->validate([
            'flight_number' => 'required|string',
            'destination' => 'nullable|string',
            'time' => 'required',
            'shipment_type' => 'required|string',
            'shipment_category' => 'nullable|array',
            'notes' => 'nullable|string',
            'date' => 'nullable|date',
            'awbs' => 'nullable|array',
            'awbs.*.awb_prefix' => 'required_with:awbs|string',
            'awbs.*.awb_suffix' => 'required_with:awbs|string',
            'awbs.*.quantity' => 'required_with:awbs|integer',
            'awbs.*.weight' => 'required_with:awbs|numeric',
        ]);

        $flight = FlightAnnouncementExport::create([
            'flight_number' => $data['flight_number'],
            'destination' => $data['destination'] ?? '',
            'time' => $data['time'],
            'shipment_type' => $data['shipment_type'],
            'shipment_category' => $data['shipment_category'] ?? [],
            'notes' => $data['notes'] ?? '',
            'completed' => false,
            'date' => $data['date'] ?? now()->format('Y-m-d'),
        ]);

        if (!empty($data['awbs'])) {
            foreach ($data['awbs'] as $awbData) {
                $flight->awbs()->create($awbData);
            }
        }

        return response()->json(['status' => 'success', 'flight' => $flight->load('awbs')]);
    }

    // DELETE: /api/flight-announcements-export/clear
    public function clearAll()
    {
        // Prvo obriši child redove
        \DB::table('flight_announcement_export_awbs')->delete();

        // Zatim obriši parent redove
        \DB::table('flight_announcement_exports')->delete();

        return response()->json(['status' => 'cleared']);
    }

    // DELETE: /api/flight-announcements-export/{id}
    public function destroy($id)
    {
        FlightAnnouncementExport::findOrFail($id)->delete();
        return response()->json(['status' => 'deleted']);
    }

    // PATCH: /api/flight-announcements-export/{id}/complete
    public function markComplete($id)
    {
        $flight = FlightAnnouncementExport::findOrFail($id);
        $flight->completed = true;
        $flight->save();

        return response()->json(['status' => 'completed']);
    }

    public function update(Request $request, $id)
    {
        $flight = FlightAnnouncementExport::findOrFail($id);

        $data = $request->validate([
            'flight_number' => 'required|string',
            'destination' => 'nullable|string',
            'time' => 'required',
            'shipment_type' => 'required|string',
            'shipment_category' => 'nullable|array',
            'notes' => 'nullable|string',
            'awbs' => 'nullable|array',
            'awbs.*.awb_prefix' => 'required_with:awbs|string',
            'awbs.*.awb_suffix' => 'required_with:awbs|string',
            'awbs.*.quantity' => 'required_with:awbs|integer',
            'awbs.*.weight' => 'required_with:awbs|numeric',
        ]);

        $flight->update([
            'flight_number' => $data['flight_number'],
            'destination' => $data['destination'] ?? '',
            'time' => $data['time'],
            'shipment_type' => $data['shipment_type'],
            'shipment_category' => $data['shipment_category'] ?? [],
            'notes' => $data['notes'] ?? '',
        ]);

        // update awbs
        $flight->awbs()->delete();
        if (!empty($data['awbs'])) {
            foreach ($data['awbs'] as $awbData) {
                $flight->awbs()->create($awbData);
            }
        }

        return response()->json(['status' => 'updated', 'flight' => $flight->load('awbs')]);
    }

}
