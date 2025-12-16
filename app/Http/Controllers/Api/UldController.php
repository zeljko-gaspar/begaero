<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Uld;
use Illuminate\Http\Request;

class UldController extends Controller
{
    public function index()
    {
        return response()->json(Uld::orderBy('company')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company' => 'required|string',
            'uldType' => 'required|string',
            'uldCode' => 'required|string',
        ]);

        $new = Uld::create([
            'id' => uniqid(),
            'company' => $data['company'],
            'uldType' => $data['uldType'],
            'uldCode' => strtoupper($data['uldCode']),
            'status' => 'zadužen',
        ]);

        return response()->json(['success' => true, 'item' => $new]);
    }

    public function toggle($id)
    {
        $item = Uld::findOrFail($id);
        $item->status = $item->status === 'zadužen' ? 'razdužen' : 'zadužen';
        $item->save();

        return response()->json(['success' => true]);
    }

    public function update(Request $request, $id)
    {
        $item = Uld::findOrFail($id);

        $request->validate([
            'company' => 'required',
            'uldType' => 'required',
            'uldCode' => 'required',
        ]);

        $item->update([
            'company' => $request->company,
            'uldType' => $request->uldType,
            'uldCode' => strtoupper($request->uldCode),
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Uld::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function deleteRazduzeni($company)
    {
        Uld::where('company', $company)
            ->where('status', 'razdužen')
            ->delete();

        return response()->json(['success' => true]);
    }
}

