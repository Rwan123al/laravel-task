<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notes App')</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <style>
        @import url('{{ url('/css/layout.css') }}');
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M3 12l9-9 9 9M5 10v10h14V10"/></svg>
                Dashboard
            </a>
            <a href="{{ url('/db/users') }}" class="{{ request()->is('db/users*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                Users
            </a>
            <a href="{{ url('/db/sections') }}" class="{{ request()->is('db/sections*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M3 7h6l2 2h10v10H3z"/></svg>
                Sections
            </a>
            <a href="{{ url('/db/notes') }}" class="{{ request()->is('db/notes*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M5 3h11l3 3v15H5z"/><path d="M9 9h6M9 13h6M9 17h4"/></svg>
                Notes
            </a>
        </nav>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>
