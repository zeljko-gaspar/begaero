<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExportAsDocProcedure;

class ExportAsDocProcedureController extends Controller
{
    public function index()
    {
        $procedures = ExportAsDocProcedure::all();
        return view('pages.export-airserbia', compact('procedures'));
    }
}
