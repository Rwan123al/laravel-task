@extends('layout')

@section('title', 'Create Section')

@section('content')

    <h1>Create Section</h1>

    <form action="{{ url('/db/sections') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Section name" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}" placeholder="section-slug" required>
            @error('slug') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Create Section</button>
            <a href="{{ url('/db/sections') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
