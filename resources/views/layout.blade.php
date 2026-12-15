<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notes App')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
            background: #2d0a18;
            color: #fdf2f4;
            padding: 30px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #1a0610;
            border: 1px solid rgba(232, 180, 160, 0.2);
            border-radius: 4px;
            padding: 36px 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: fadeUp 0.4s ease-out;
        }
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        nav {
            display: flex;
            gap: 8px;
            padding-bottom: 20px;
            margin-bottom: 32px;
            border-bottom: 1px solid rgba(232, 180, 160, 0.15);
            flex-wrap: wrap;
        }
        nav a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            color: #d4a89a;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid transparent;
            border-radius: 2px;
            transition: 0.2s;
        }
        nav a svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        nav a:hover {
            color: #fdf2f4;
            border-color: rgba(232, 180, 160, 0.3);
        }
        nav a.active {
            background: #e8b4a0;
            color: #2d0a18;
            font-weight: 600;
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #e8b4a0;
            margin-bottom: 24px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            background: #e8b4a0;
            color: #2d0a18;
            text-decoration: none;
            border: none;
            border-radius: 2px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.2s;
        }
        .btn:hover {
            background: #c98a7a;
            transform: translateY(-1px);
        }
        .btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .btn-danger {
            background: #d94452;
            color: #fff;
        }
        .btn-danger:hover {
            background: #a82838;
        }
        .btn-secondary {
            background: transparent;
            border: 1px solid rgba(232, 180, 160, 0.3);
            color: #e8b4a0;
        }
        .btn-secondary:hover {
            background: rgba(232, 180, 160, 0.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th {
            text-align: left;
            padding: 10px 12px;
            color: #d4a89a;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(232, 180, 160, 0.15);
        }
        td {
            padding: 14px 12px;
            border-bottom: 1px solid rgba(232, 180, 160, 0.08);
            font-size: 14px;
        }
        tr:hover td {
            background: rgba(232, 180, 160, 0.04);
        }
        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .actions form {
            display: inline;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #d4a89a;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 14px;
            background: rgba(232, 180, 160, 0.05);
            border: 1px solid rgba(232, 180, 160, 0.2);
            border-radius: 2px;
            color: #fdf2f4;
            font-family: 'Outfit', sans-serif;
            font-size: 14px;
            transition: 0.2s;
        }
        .form-group select option {
            background: #1a0610;
            color: #fdf2f4;
            font-family: 'Outfit', sans-serif;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e8b4a0;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: none;
            letter-spacing: 0;
            font-size: 14px;
            color: #fdf2f4;
            cursor: pointer;
        }
        .checkbox-label input {
            width: auto;
            accent-color: #e8b4a0;
        }
        .alert {
            padding: 12px 16px;
            margin-bottom: 20px;
            background: rgba(232, 180, 160, 0.1);
            border-left: 3px solid #e8b4a0;
            color: #fce4dc;
            font-size: 14px;
        }
        .error {
            color: #ff8fa3;
            font-size: 12px;
            margin-top: 4px;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #7a3a4a;
            font-style: italic;
        }
        .dashboard-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .dashboard-badge {
            display: inline-block;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #e8b4a0;
            border-top: 1px solid #e8b4a0;
            border-bottom: 1px solid #e8b4a0;
            padding: 6px 20px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .dashboard-header h1 {
            font-size: 40px;
            margin-bottom: 12px;
        }
        .dashboard-subtitle {
            color: #d4a89a;
            font-size: 15px;
            font-weight: 300;
            letter-spacing: 1px;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }
        .dashboard-card {
            display: block;
            text-decoration: none;
            color: inherit;
            background: rgba(232, 180, 160, 0.04);
            border: 1px solid rgba(232, 180, 160, 0.15);
            border-radius: 4px;
            padding: 32px 28px;
            transition: 0.3s;
        }
        .dashboard-card:hover {
            transform: translateY(-6px);
            border-color: rgba(232, 180, 160, 0.5);
            box-shadow: 0 20px 40px -15px rgba(232, 180, 160, 0.4);
        }
        .card-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: rgba(232, 180, 160, 0.1);
            border: 1px solid rgba(232, 180, 160, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        .card-icon svg {
            width: 26px;
            height: 26px;
            stroke: #e8b4a0;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .dashboard-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 10px;
            color: #fff;
        }
        .dashboard-card p {
            color: #d4a89a;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 18px;
        }
        .card-link {
            color: #e8b4a0;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 24px;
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
        .details-box {
            background: rgba(232, 180, 160, 0.04);
            border: 1px solid rgba(232, 180, 160, 0.15);
            border-radius: 4px;
            padding: 24px 28px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid rgba(232, 180, 160, 0.08);
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #d4a89a;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
        }
        .detail-value {
            color: #fdf2f4;
            font-size: 15px;
            font-weight: 500;
        }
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
