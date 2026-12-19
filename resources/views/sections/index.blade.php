@extends('layout')

@section('title', 'Sections')

@section('content')

    <div class="page-header">
        <h1>Sections</h1>
        <a href="{{ url('/db/sections/create') }}" class="btn">+ New Section</a>
    </div>

    <div class="card-grid">
        @forelse ($sections as $section)
            <div class="item-card">
                <div class="item-header">
                    <span class="item-id">#{{ $section->id }}</span>
                    <div class="item-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 7h6l2 2h10v10H3z"/>
                        </svg>
                    </div>
                </div>
                <h2 class="item-title">{{ $section->name }}</h2>
                <p class="item-subtitle">{{ $section->slug }}</p>
                <div class="item-actions">
                    <a href="{{ url('/db/sections/' . $section->id) }}" class="btn btn-secondary">View</a>
                    <a href="{{ url('/db/sections/' . $section->id . '/edit') }}" class="btn">Edit</a>
                    <form action="{{ url('/db/sections/' . $section->id) }}" method="POST" onsubmit="return confirm('Delete this section?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state-card">No sections found. Click "+ New Section" to add one.</div>
        @endforelse
    </div>

@endsection