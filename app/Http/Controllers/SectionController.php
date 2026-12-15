<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::all();
        return view('sections.index', ['sections' => $sections]);
    }

    public function create()
    {
        return view('sections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sections,slug',
        ]);

        Section::create($validated);

        return redirect('/db/sections')->with('success', 'Section created successfully');
    }

    public function show(Section $section)
    {
        return view('sections.show', ['section' => $section]);
    }

    public function edit(Section $section)
    {
        return view('sections.edit', ['section' => $section]);
    }

    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:sections,slug,' . $section->id,
        ]);

        $section->update($validated);

        return redirect('/db/sections')->with('success', 'Section updated successfully');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect('/db/sections')->with('success', 'Section deleted successfully');
    }
}
