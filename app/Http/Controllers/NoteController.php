<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::all();
        return view('notes.index', ['notes' => $notes]);
    }

    public function create()
    {
        $users = User::all();
        return view('notes.create', ['users' => $users]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_archived' => 'nullable|boolean',
        ]);

        $validated['is_archived'] = $request->has('is_archived');

        Note::create($validated);

        return redirect('/db/notes')->with('success', 'Note created successfully');
    }

    public function show(Note $note)
    {
        return view('notes.show', ['note' => $note]);
    }

    public function edit(Note $note)
    {
        $users = User::all();
        return view('notes.edit', ['note' => $note, 'users' => $users]);
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'user_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_archived' => 'nullable|boolean',
        ]);

        $validated['is_archived'] = $request->has('is_archived');

        $note->update($validated);

        return redirect('/db/notes')->with('success', 'Note updated successfully');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return redirect('/db/notes')->with('success', 'Note deleted successfully');
    }
}
