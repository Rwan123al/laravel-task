@extends('layout')

@section('title', 'Notes')

@section('content')

    <div class="page-header">
        <h1>Notes</h1>
        <a href="{{ url('/notes/create') }}" class="btn">+ New Note</a>
    </div>

    <div class="notes-grid">
        @forelse ($notes as $note)
            <div class="note-card">
                <div class="note-header">
                    <span class="note-id">#{{ $note->id }}</span>
                    @if($note->is_archived)
                        <span class="note-status note-status-archived">Archived</span>
                    @else
                        <span class="note-status note-status-active">Active</span>
                    @endif
                </div>
                <h3 class="note-title">{{ $note->title }}</h3>
                <p class="note-excerpt">{{ $note->content }}</p>
                <div class="note-actions">
                    <a href="{{ url('/notes/' . $note->id) }}" class="btn btn-secondary">View</a>
                    <a href="{{ url('/notes/' . $note->id . '/edit') }}" class="btn">Edit</a>
                    <form action="{{ url('/notes/' . $note->id) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-grid">No notes found. Click "+ New Note" to add one.</div>
        @endforelse
    </div>

@endsection
