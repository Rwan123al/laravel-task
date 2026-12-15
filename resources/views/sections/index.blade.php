@extends('layout')

@section('title', 'Sections')

@section('content')

    <div class="page-header">
        <h1>Sections</h1>
        <a href="{{ url('/db/sections/create') }}" class="btn">+ New Section</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sections as $section)
                <tr>
                    <td>#{{ $section->id }}</td>
                    <td>{{ $section->name }}</td>
                    <td>{{ $section->slug }}</td>
                    <td class="actions">
                        <a href="{{ url('/db/sections/' . $section->id) }}" class="btn btn-secondary">View</a>
                        <a href="{{ url('/db/sections/' . $section->id . '/edit') }}" class="btn">Edit</a>
                        <form action="{{ url('/db/sections/' . $section->id) }}" method="POST" onsubmit="return confirm('Delete this section?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">No sections found. Click "+ New Section" to add one.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
