<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkingHours;
use Illuminate\Http\Request;

class WorkingHoursController extends Controller
{
    public function index()
    {
        return response()->json(WorkingHours::all());
    }

    public function updateAll(Request $request)
    {
        foreach ($request->all() as $item) {
            WorkingHours::where("mesec", $item["mesec"])
                ->update([
                    "radni_dani" => (int) $item["radni_dani"],
                    "casovi" => (int) $item["casovi"],
                ]);
        }

        return response()->json(["success" => true, "message" => "Podaci uspešno sačuvani."]);
    }
}
