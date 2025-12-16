<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phone;
use App\Models\Email;
use App\Models\ShcCode;

class OtherController extends Controller
{
    public function index()
    {
        return view('pages.other', [
            'phones' => Phone::all(),
            'emails' => Email::all(),
            'shc' => ShcCode::all(),
        ]);
    }
}
