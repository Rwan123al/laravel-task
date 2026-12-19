@extends('layout')

@section('title', 'Note Details')

@section('content')

    <h1>Note Details</h1>

    <div class="details-box">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value">#{{ $note->id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">User ID</span>
            <span class="detail-value">#{{ $note->user_id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Title</span>
            <span class="detail-value">{{ $note->title }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Content</span>
            <span class="detail-value">{{ $note->content }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Status</span>
            <span class="detail-value">
                @if($note->is_archived)
                    <span class="badge badge-admin">Archived</span>
                @else
                    <span class="badge badge-user">Active</span>
                @endif
            </span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Tags</span>
            <span class="detail-value">
                @forelse($note->tags as $tag)
                    <span class="badge badge-user">{{ $tag->name }}</span>
                @empty
                    <span style="color:#a05a6a;">—</span>
                @endforelse
            </span>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ url('/db/notes/' . $note->id . '/edit') }}" class="btn">Edit</a>
        <a href="{{ url('/db/notes') }}" class="btn btn-secondary">Back to List</a>
    </div>

@endsection