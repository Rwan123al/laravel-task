@extends('layout')

@section('title', 'Section Details')

@section('content')

    <h1>Section Details</h1>

    <div class="details-box">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span class="detail-value">#{{ $section->id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span class="detail-value">{{ $section->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Slug</span>
            <span class="detail-value">{{ $section->slug }}</span>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ url('/db/sections/' . $section->id . '/edit') }}" class="btn">Edit</a>
        <a href="{{ url('/db/sections') }}" class="btn btn-secondary">Back to List</a>
    </div>

@endsection
