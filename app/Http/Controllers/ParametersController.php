<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parameter;

class ParametersController extends Controller
{
    public function index()
    {
        $items = Parameter::all();
        return view('pages.parameters', compact('items'));
    }
}
