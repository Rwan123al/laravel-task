<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user['name'] }} · Profile</title>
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
            background: radial-gradient(circle at 80% 20%, #4c1d95 0%, #0f172a 45%, #020617 100%);
            color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.35), transparent 70%);
            top: -150px;
            left: -100px;
            filter: blur(60px);
            z-index: 0;
            animation: float 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.3), transparent 70%);
            bottom: -150px;
            right: -100px;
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
            max-width: 620px;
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 28px;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #60a5fa;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 36px;
            padding-bottom: 32px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .avatar-large {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 34px;
            color: #fff;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            box-shadow:
                0 8px 30px rgba(59, 130, 246, 0.5),
                inset 0 2px 0 rgba(255, 255, 255, 0.2);
            flex-shrink: 0;
        }

        .profile-title h1 {
            font-size: 30px;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff 0%, #93c5fd 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
        }

        .profile-title .role {
            display: inline-block;
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #a78bfa;
            background: rgba(139, 92, 246, 0.12);
            border: 1px solid rgba(139, 92, 246, 0.3);
            padding: 4px 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        .details {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            transition: all 0.3s ease;
        }

        .detail-row:hover {
            border-color: rgba(96, 165, 250, 0.35);
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(4px);
        }

        .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .icon-blue {
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.25);
        }

        .icon-purple {
            background: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
            border: 1px solid rgba(139, 92, 246, 0.25);
        }

        .icon-emerald {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .detail-value {
            font-size: 16px;
            color: #e2e8f0;
            font-weight: 500;
        }

        @media (max-width: 500px) {
            .container { padding: 32px 24px; }
            .profile-header { flex-direction: column; text-align: center; }
            .profile-title h1 { font-size: 24px; }
            .avatar-large { width: 76px; height: 76px; font-size: 28px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/users') }}" class="back-link">
            <span>←</span> Back to Users List
        </a>

        <div class="profile-header">
            <div class="avatar-large">
                {{ strtoupper(substr($user['name'], 0, 1)) }}
            </div>
            <div class="profile-title">
                <h1>{{ $user['name'] }}</h1>
                <span class="role">User Profile</span>
            </div>
        </div>

        <div class="details">
            <div class="detail-row">
                <div class="icon-box icon-blue">👤</div>
                <div class="detail-content">
                    <div class="detail-label">Name</div>
                    <div class="detail-value">{{ $user['name'] }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="icon-box icon-purple">✉️</div>
                <div class="detail-content">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $user['email'] }}</div>
                </div>
            </div>

            <div class="detail-row">
                <div class="icon-box icon-emerald">📞</div>
                <div class="detail-content">
                    <div class="detail-label">Phone Number</div>
                    <div class="detail-value">{{ $user['phone_number'] }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
