<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;

class NotesApiController extends Controller
{
    public function index()
    {
        return response()->json(Note::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|integer',
            'category' => 'required|string',
            'subject' => 'nullable|string',
            'note' => 'required|string',
            'important' => 'boolean'
        ]);

        if (!empty($data['id'])) {
            $note = Note::find($data['id']);
            if (!$note)
                return response()->json(['error' => 'Not found'], 404);
            $note->update($data);
        } else {
            Note::create($data);
        }

        return response()->json(['status' => 'success']);
    }

    public function delete($id)
    {
        Note::where('id', $id)->delete();
        return response()->json(['status' => 'deleted', 'id' => $id]);
    }
}
