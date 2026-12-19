@extends('layout')

@section('title', 'Notes')

@section('content')

    <div class="page-header">
        <h1>Notes</h1>
        <a href="{{ url('/db/notes/create') }}" class="btn">+ New Note</a>
    </div>

    <div class="card-grid">
        @forelse ($notes as $note)
            <div class="item-card">
                <div class="item-header">
                    <span class="item-id">#{{ $note->id }}</span>
                    <div class="item-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M5 3h11l3 3v15H5z"/>
                            <path d="M9 9h6M9 13h6M9 17h4"/>
                        </svg>
                    </div>
                </div>
                <h2 class="item-title">{{ $note->title }}</h2>
                <p class="item-subtitle">{{ \Illuminate\Support\Str::limit($note->content, 80) }}</p>
                <div class="item-meta">
                    @if($note->is_archived)
                        <span class="badge badge-admin">Archived</span>
                    @else
                        <span class="badge badge-user">Active</span>
                    @endif
                    @foreach($note->tags as $tag)
                        <span class="badge badge-user">{{ $tag->name }}</span>
                    @endforeach
                </div>
                <div class="item-actions">
                    <a href="{{ url('/db/notes/' . $note->id) }}" class="btn btn-secondary">View</a>
                    <a href="{{ url('/db/notes/' . $note->id . '/edit') }}" class="btn">Edit</a>
                    <form action="{{ url('/db/notes/' . $note->id) }}" method="POST" onsubmit="return confirm('Delete this note?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state-card">No notes found. Click "+ New Note" to add one.</div>
        @endforelse
    </div>

@endsection