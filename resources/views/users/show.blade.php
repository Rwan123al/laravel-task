@extends('layout')

@section('title', 'User Details')

@section('content')
    <h1>User Details</h1>

    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 24px;">
        <p style="margin-bottom: 14px;">
            <strong style="color: #94a3b8; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">ID
</strong>
            <br><span style="font-size: 16px;">#{{ $user->id }}</span></p>
        <p style="margin-bottom: 14px;"><strong style="color: #94a3b8; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Name</strong><br><span style="font-size: 16px; font-weight: 500;">{{ $user->name }}</span></p>
        <p style="margin-bottom: 14px;"><strong style="color: #94a3b8; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Email</strong><br><span style="font-size: 16px;">{{ $user->email }}</span></p>
        <p><strong style="color: #94a3b8; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Role</strong><br><span style="display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; {{ $user->role === 'admin' ? 'background: rgba(139,92,246,0.15); color: #a78bfa; border: 1px solid rgba(139,92,246,0.3);' : 'background: rgba(59,130,246,0.15); color: #60a5fa; border: 1px solid rgba(59,130,246,0.3);' }}">{{ $user->role }}</span></p>
    </div>

    <div style="margin-top: 24px; display: flex; gap: 10px;">
        <a href="{{ url('/db/users/' . $user->id . '/edit') }}" class="btn">Edit</a>
        <a href="{{ url('/db/users') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection
