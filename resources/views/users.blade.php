<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 20% 20%, #1e3a8a 0%, #0f172a 45%, #020617 100%);
            color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow-x: hidden;
        }

        /* توهج خلفي */
        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.35), transparent 70%);
            top: -150px;
            right: -100px;
            filter: blur(60px);
            z-index: 0;
            animation: float 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.3), transparent 70%);
            bottom: -150px;
            left: -100px;
            filter: blur(60px);
            z-index: 0;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 640px;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 48px 40px;
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.08);
            animation: fadeUp 0.6s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
            margin-bottom: 36px;
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #60a5fa;
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(59, 130, 246, 0.3);
            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 16px;
            font-weight: 600;
        }

        h1 {
            font-size: 36px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff 0%, #93c5fd 50%, #c4b5fd 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 15px;
            font-weight: 300;
        }

        .users-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .user-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            text-decoration: none;
            color: #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .user-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(139, 92, 246, 0.15));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .user-card:hover {
            transform: translateY(-2px) scale(1.01);
            border-color: rgba(96, 165, 250, 0.4);
            box-shadow: 0 10px 30px -10px rgba(59, 130, 246, 0.5);
        }

        .user-card:hover::before {
            opacity: 1;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: #fff;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            flex-shrink: 0;
        }

        .user-name {
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .user-id {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        .arrow {
            font-size: 20px;
            color: #60a5fa;
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .user-card:hover .arrow {
            transform: translateX(4px);
        }

        .footer {
            text-align: center;
            margin-top: 32px;
            font-size: 13px;
            color: #475569;
        }

        @media (max-width: 500px) {
            .container { padding: 32px 24px; }
            h1 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <span class="badge">Team Directory</span>
            <h1>Users List</h1>
            <p class="subtitle">اختر مستخدماً لعرض تفاصيله الكاملة</p>
        </div>

        <ul class="users-list">
            @foreach ($users as $user)
                <li>
                    <a href="{{ url('/user/' . $user['id']) }}" class="user-card">
                        <div class="user-info">
                            <div class="avatar">
                                {{ strtoupper(substr($user['name'], 0, 1)) }}
                            </div>
                            <div>
                                <div class="user-name">{{ $user['name'] }}</div>
                                <div class="user-id">ID #{{ $user['id'] }}</div>
                            </div>
                        </div>
                        <span class="arrow">→</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="footer">
            Laravel Routing Task · {{ count($users) }} users
        </div>
    </div>
</body>
</html>
