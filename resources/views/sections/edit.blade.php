@extends('layout')

@section('title', 'Edit Section')

@section('content')

    <h1>Edit Section</h1>

    <form action="{{ url('/db/sections/' . $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $section->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $section->slug) }}" required>
            @error('slug') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Update Section</button>
            <a href="{{ url('/db/sections') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

@endsection
