<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(): View
    {
        $notes = Note::all();

        return view('notes.index', compact('notes'));
    }

    public function create(): View
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_archived' => 'nullable|boolean',
        ]);

        $validated['is_archived'] = $request->has('is_archived');
        $validated['user_id'] = 1;

        Note::create($validated);

        return redirect('/notes')->with('success', 'Note created.');
    }

    public function show(Note $note): View
    {
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note): View
    {
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_archived' => 'nullable|boolean',
        ]);

        $validated['is_archived'] = $request->has('is_archived');

        $note->update($validated);

        return redirect('/notes')->with('success', 'Note updated.');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return redirect('/notes')->with('success', 'Note deleted.');
    }
}
