@extends('layout')

@section('title', 'Notes')

@section('content')

    <div class="page-header">
        <h1>Notes</h1>
    </div>

    <table class="soft-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($notes as $note)
                <tr>
                    <td class="id-cell">#{{ $note->id }}</td>
                    <td>{{ $note->title }}</td>
                    <td class="actions">
                        <a href="{{ url('/notes/' . $note->id) }}" class="btn btn-secondary">View</a>
                        <a href="#" class="btn btn-secondary">Edit</a>
                        <a href="#" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty-state">No notes found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
