<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Declaration;

class DeclarationController extends Controller
{
    public function getLast()
    {
        $last = Declaration::latest()->first();

        if (!$last) {
            return response()->json([]);
        }

        return response()->json([
            'declaration' => $last->declaration,
            'timestamp' => $last->created_at->format('d-m-Y H:i:s')
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'declaration' => ['required', 'digits:4']
        ]);

        $declaration = Declaration::create([
            'declaration' => $request->declaration
        ]);

        return response('Sačuvano uspešno!', 200);
    }
}
