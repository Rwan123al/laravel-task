@extends('layout')

@section('title', 'Notes')

@section('content')

    <div class="page-header">
        <h1>Notes</h1>
        <a href="{{ url('/db/notes/create') }}" class="btn">+ New Note</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($notes as $note)
                <tr>
                    <td>#{{ $note->id }}</td>
                    <td>#{{ $note->user_id }}</td>
                    <td>{{ $note->title }}</td>
                    <td>
                        @if($note->is_archived)
                            <span class="badge badge-admin">Archived</span>
                        @else
                            <span class="badge badge-user">Active</span>
                        @endif
                    </td>
                    <td class="actions">
                        <a href="{{ url('/db/notes/' . $note->id) }}" class="btn btn-secondary">View</a>
                        <a href="{{ url('/db/notes/' . $note->id . '/edit') }}" class="btn">Edit</a>
                        <form action="{{ url('/db/notes/' . $note->id) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">No notes found. Click "+ New Note" to add one.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
