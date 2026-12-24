@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <style>
        @import url('{{ url('/css/dashboard.css') }}');
    </style>

    <div class="dashboard-header">
        <span class="dashboard-badge">Laravel Task 3-1</span>
        <h1>Notes <em>Controller</em></h1>
        <p class="dashboard-subtitle">MVC &amp; CRUD · Read-Only Interface</p>
    </div>

    <div class="dashboard-grid">

        <a href="{{ url('/notes') }}" class="dashboard-card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M5 3h11l3 3v15H5z"/>
                    <path d="M9 9h6M9 13h6M9 17h4"/>
                </svg>
            </div>
            <div class="card-content">
                <h2>Notes</h2>
                <p>Read-only view of all notes</p>
                <span class="card-link">Open</span>
            </div>
        </a>

    </div>
@endsection
