@extends('layout')

@section('title', 'Create Note')

@section('content')

    <h1>Create Note</h1>

    <form action="{{ url('/db/notes') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>User</label>
            <select name="user_id" required>
                <option value="">-- Select User --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} (#{{ $user->id }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="error">{{ $message }}</div> @enderror
        </div>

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
            <a href="{{ url('/db/notes') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
