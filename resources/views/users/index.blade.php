@extends('layout')

@section('title', 'Users')

@section('content')

    <style>
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }
        .badge-admin {
            background: rgba(232, 180, 160, 0.15);
            color: #e8b4a0;
            border: 1px solid rgba(232, 180, 160, 0.3);
        }
        .badge-admin::before {
            background: #e8b4a0;
            box-shadow: 0 0 6px rgba(232, 180, 160, 0.8);
        }
        .badge-user {
            background: rgba(212, 168, 154, 0.1);
            color: #d4a89a;
            border: 1px solid rgba(212, 168, 154, 0.2);
        }
        .badge-user::before {
            background: #d4a89a;
            box-shadow: 0 0 6px rgba(212, 168, 154, 0.6);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }
        .page-header h1 {
            margin-bottom: 0;
        }
    </style>

    <div class="page-header">
        <h1>Users</h1>
        <a href="{{ url('/db/users/create') }}" class="btn">+ New User</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="actions">
                        <a href="{{ url('/db/users/' . $user->id) }}" class="btn btn-secondary">View</a>
                        <a href="{{ url('/db/users/' . $user->id . '/edit') }}" class="btn">Edit</a>
                        <form action="{{ url('/db/users/' . $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">No users found. Click "+ New User" to add one.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
