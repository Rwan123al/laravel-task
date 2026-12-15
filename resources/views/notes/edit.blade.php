@extends('layout')

@section('title', 'Edit Note')

@section('content')

    <h1>Edit Note</h1>

    <form action="{{ url('/db/notes/' . $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>User</label>
            <select name="user_id" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $note->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} (#{{ $user->id }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="error">{{ $message }}</div> @enderror
        </div>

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
            <a href="{{ url('/db/notes') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
