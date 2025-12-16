<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExportForeignDocProcedure;

class ExportForeignDocProcedureController extends Controller
{
    public function index()
    {
        $procedures = ExportForeignDocProcedure::all();
        return view('pages.export-foreign', compact('procedures'));
    }

}