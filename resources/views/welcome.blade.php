<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome · Task 2-1</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(circle at 50% 30%, #4a1228 0%, #2d0a18 45%, #14050a 100%);
            color: #fdf2f4;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(232,180,160,0.18), transparent 70%);
            top: -250px; left: -200px;
            filter: blur(80px);
            animation: float 12s ease-in-out infinite;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(200,120,140,0.15), transparent 70%);
            bottom: -200px; right: -150px;
            filter: blur(80px);
            animation: float 14s ease-in-out infinite reverse;
            pointer-events: none;
        }

        .ornament {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 1000px;
            height: 1000px;
            border: 1px solid rgba(232,180,160,0.06);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .ornament::before {
            content: '';
            position: absolute;
            inset: 80px;
            border: 1px solid rgba(232,180,160,0.04);
            border-radius: 50%;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-40px); }
        }

        .welcome-card {
            position: relative;
            z-index: 2;
            max-width: 600px;
            width: 100%;
            background: linear-gradient(145deg, rgba(45,10,24,0.85), rgba(20,5,10,0.95));
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(232,180,160,0.25);
            border-radius: 4px;
            padding: 64px 56px;
            text-align: center;
            box-shadow:
                0 40px 80px -20px rgba(0,0,0,0.8),
                0 0 0 1px rgba(232,180,160,0.1),
                inset 0 1px 0 rgba(232,180,160,0.15);
            animation: fadeUp 0.8s ease-out;
        }

        .welcome-card::before,
        .welcome-card::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 30px;
            border: 2px solid #e8b4a0;
        }

        .welcome-card::before {
            top: -1px;
            left: -1px;
            border-right: none;
            border-bottom: none;
        }

        .welcome-card::after {
            bottom: -1px;
            right: -1px;
            border-left: none;
            border-top: none;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .crown {
            font-size: 56px;
            margin-bottom: 24px;
            display: inline-block;
            filter: drop-shadow(0 0 20px rgba(232,180,160,0.6));
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { filter: drop-shadow(0 0 20px rgba(232,180,160,0.6)); }
            50% { filter: drop-shadow(0 0 35px rgba(232,180,160,0.9)); }
        }

        .divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .divider .line {
            width: 60px;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e8b4a0);
        }

        .divider .line:last-child {
            background: linear-gradient(90deg, #e8b4a0, transparent);
        }

        .divider .diamond {
            width: 8px;
            height: 8px;
            background: #e8b4a0;
            transform: rotate(45deg);
            box-shadow: 0 0 12px rgba(232,180,160,0.8);
        }

        .badge {
            display: inline-block;
            font-size: 10px;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #e8b4a0;
            padding: 6px 0;
            margin-bottom: 16px;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 18px;
            background: linear-gradient(135deg, #ffffff 0%, #fce4dc 40%, #e8b4a0 70%, #c98a7a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .subtitle {
            font-size: 16px;
            color: #d4a89a;
            font-weight: 300;
            margin-bottom: 10px;
            line-height: 1.6;
            letter-spacing: 0.5px;
        }

        .task-name {
            font-size: 13px;
            color: #e8b4a0;
            font-weight: 500;
            margin-bottom: 44px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 42px;
            background: linear-gradient(135deg, #e8b4a0 0%, #c98a7a 100%);
            color: #2d0a18;
            text-decoration: none;
            border-radius: 2px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
            box-shadow:
                0 10px 30px rgba(232,180,160,0.35),
                inset 0 1px 0 rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
        }

        .cta-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s ease;
        }

        .cta-btn:hover::before {
            left: 100%;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow:
                0 18px 40px rgba(232,180,160,0.55),
                inset 0 1px 0 rgba(255,255,255,0.4);
        }

        .cta-btn .arrow {
            transition: transform 0.3s ease;
        }

        .cta-btn:hover .arrow {
            transform: translateX(6px);
        }

        .footer-note {
            margin-top: 40px;
            font-size: 11px;
            color: #7a3a4a;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        @media (max-width: 600px) {
            .welcome-card { padding: 44px 32px; }
            h1 { font-size: 40px; }
            .cta-btn { padding: 16px 32px; font-size: 13px; }
        }
    </style>
</head>
<body>
    <div class="ornament"></div>

    <div class="welcome-card">
        <div class="crown">♛</div>

        <div class="divider">
            <span class="line"></span>
            <span class="diamond"></span>
            <span class="line"></span>
        </div>

        <span class="badge">Get Alpha Bit</span>

        <h1>مرحباً بك</h1>

        <p class="subtitle">
            أهلاً فيك في تطبيق إدارة الملاحظات
        </p>

        <p class="task-name">
            Laravel Task 2-1 · Database & Models
        </p>

        <a href="{{ url('/dashboard') }}" class="cta-btn">
            GO TO DASHBOARD
            <span class="arrow">→</span>
        </a>

        <div class="footer-note">
            Backend Laravel · Level 1
        </div>
    </div>
</body>
</html>
