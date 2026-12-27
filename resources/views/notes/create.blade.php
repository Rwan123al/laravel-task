@extends('layout')

@section('title', 'Create Note')

@section('content')

    <div class="page-header">
        <h1>Create Note</h1>
    </div>

    <form action="{{ url('/notes') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Note title" required>
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Content</label>
            <textarea name="content" placeholder="Write your note here..." required>{{ old('content') }}</textarea>
            @error('content') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_archived" value="1" {{ old('is_archived') ? 'checked' : '' }}>
                Mark as Archived
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Create Note</button>
            <a href="{{ url('/notes') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
