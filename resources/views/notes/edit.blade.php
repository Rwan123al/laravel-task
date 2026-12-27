@extends('layout')

@section('title', 'Edit Note')

@section('content')

    <div class="page-header">
        <h1>Edit Note</h1>
    </div>

    <form action="{{ url('/notes/' . $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $note->title) }}" required>
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Content</label>
            <textarea name="content" required>{{ old('content', $note->content) }}</textarea>
            @error('content') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_archived" value="1" {{ $note->is_archived ? 'checked' : '' }}>
                Mark as Archived
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Update Note</button>
            <a href="{{ url('/notes') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
