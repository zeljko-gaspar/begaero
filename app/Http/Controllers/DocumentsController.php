<?php

namespace App\Http\Controllers;
use App\Models\Document;

use Illuminate\Http\Request;

class DocumentsController extends Controller
{
    public function documents()
    {
        $items = Document::all();

        return view('pages.documents', compact('items'));
    }
}
