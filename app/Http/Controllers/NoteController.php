<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use Illuminate\Support\Str;


class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $note = Note::create($request->all());
        return redirect()->route('notes.show', $note->id);
    }

    public function show($id)
    {
        $note = Note::findOrFail($id);
        return view('notes.show', compact('note'));
    }

    public function edit($id)
    {
        $note = Note::findOrFail($id);
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $note->update($request->all());
        return redirect()->route('notes.show', $note->id);
    }

    public function destroy($id)
{
    $note = Note::findOrFail($id);
    $note->delete();
    return redirect()->route('notes.index')->with('success', 'Note deleted successfully');
}

}

