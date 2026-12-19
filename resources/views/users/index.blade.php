@extends('layout')

@section('title', 'Users')

@section('content')

    <div class="page-header">
        <h1>Users</h1>
        <a href="{{ url('/db/users/create') }}" class="btn">+ New User</a>
    </div>

    <div class="card-grid">
        @forelse ($users as $user)
            <div class="item-card">
                <div class="item-header">
                    <span class="item-id">#{{ $user->id }}</span>
                    <div class="item-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                    </div>
                </div>
                <h2 class="item-title">{{ $user->name }}</h2>
                <p class="item-subtitle">{{ $user->email }}</p>
                <div class="item-meta">
                    <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                        {{ $user->role }}
                    </span>
                </div>
                <div class="item-actions">
                    <a href="{{ url('/db/users/' . $user->id) }}" class="btn btn-secondary">View</a>
                    <a href="{{ url('/db/users/' . $user->id . '/edit') }}" class="btn">Edit</a>
                    <form action="{{ url('/db/users/' . $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state-card">No users found. Click "+ New User" to add one.</div>
        @endforelse
    </div>

@endsection