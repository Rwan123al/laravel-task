@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <style>
        @import url('{{ url('/css/dashboard.css') }}');
    </style>

    <div class="dashboard-header">
        <span class="dashboard-badge">Laravel Task 2-2</span>
        <h1>Relationships <em>&</em> Seeders</h1>
        <p class="dashboard-subtitle">Choose a section to manage</p>
    </div>

    <div class="dashboard-grid">

        <a href="{{ url('/db/users') }}" class="dashboard-card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                </svg>
            </div>
            <div class="card-content">
                <h2>Users</h2>
                <p>Manage all users in the system</p>
                <span class="card-link">Open</span>
            </div>
        </a>

        <a href="{{ url('/db/sections') }}" class="dashboard-card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 7h6l2 2h10v10H3z"/>
                </svg>
            </div>
            <div class="card-content">
                <h2>Sections</h2>
                <p>Manage all sections in the system</p>
                <span class="card-link">Open</span>
            </div>
        </a>

        <a href="{{ url('/db/notes') }}" class="dashboard-card">
            <div class="card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M5 3h11l3 3v15H5z"/>
                    <path d="M9 9h6M9 13h6M9 17h4"/>
                </svg>
            </div>
            <div class="card-content">
                <h2>Notes</h2>
                <p>Manage all notes in the system</p>
                <span class="card-link">Open</span>
            </div>
        </a>

    </div>
@endsection
