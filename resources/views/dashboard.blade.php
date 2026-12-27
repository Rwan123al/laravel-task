@extends('layout')

@section('title', 'Dashboard')

@section('content')
    <style>
        @import url('{{ url('/css/dashboard.css') }}');
    </style>

    <div class="dashboard-header">
        <span class="dashboard-badge">Laravel Task 3-2</span>
        <h1>Notes <em>CRUD</em></h1>
        <p class="dashboard-subtitle">Full Create, Read, Update, Delete Interface</p>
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
                <p>Open Notes CRUD</p>
            </div>
            <span class="card-link">→</span>
        </a>
    </div>
@endsection
