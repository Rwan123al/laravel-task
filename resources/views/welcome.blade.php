<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | الرئيسية</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,600&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4a373; /* ذهبي ناعم */
            --text-dark: #4a4a4a;
            --bg-gradient: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            --pink-soft: #f8e1e7;
            --purple-soft: #e6e6fa;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* شريط التنقل الفخم */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            margin-right: 30px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            right: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after, .nav-links a.active::after {
            width: 100%;
        }

        /* القسم الرئيسي (Hero Section) */
        .hero {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            padding: 50px 20px;
        }

        /* تأثيرات الإضاءة الخلفية (Glow Effects) */
        .glow-circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.6;
        }

        .glow-1 {
            width: 400px;
            height: 400px;
            background: var(--pink-soft);
            top: 10%;
            right: 15%;
            animation: float 6s ease-in-out infinite;
        }

        .glow-2 {
            width: 300px;
            height: 300px;
            background: var(--purple-soft);
            bottom: 10%;
            left: 15%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
            100% { transform: translateY(0px) scale(1); }
        }

        /* محتوى النص */
        .hero-content {
            max-width: 800px;
            animation: fadeIn 1.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem;
            color: var(--text-dark);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        h1 span {
            color: var(--primary);
            font-style: italic;
        }

        p.subtitle {
            font-size: 1.3rem;
            color: #777;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* زر فخم */
        .btn-explore {
            display: inline-block;
            background: linear-gradient(135deg, #d4a373, #b5835a);
            color: white;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 700;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.3);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn-explore:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(212, 163, 115, 0.5);
            background: white;
            color: var(--primary);
            border-color: var(--primary);
        }

        /* جعل التصميم متجاوباً مع الهواتف */
        @media (max-width: 768px) {
            h1 { font-size: 3rem; }
            .navbar { padding: 15px 20px; }
            .nav-links a { margin-right: 15px; font-size: 0.9rem; }
            .glow-1, .glow-2 { width: 200px; height: 200px; }
        }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar">
        <a href="/" class="navbar-brand">Lumière</a>
        <div class="nav-links">
            <a href="/" class="active">الرئيسية</a>
            <a href="/about">من أنا</a>
            <a href="/contact">تواصل معي</a>
        </div>
    </nav>

    <!-- القسم الرئيسي -->
    <section class="hero">
        <!-- تأثيرات الإضاءة في الخلفية -->
        <div class="glow-circle glow-1"></div>
        <div class="glow-circle glow-2"></div>

        <div class="hero-content">
            <h1>أهلاً بك في <br><span>Lumière</span></h1>
            <p class="subtitle">
                مساحة رقمية تجمع بين فن التصميم ودقة البرمجة. <br>
                اكتشف المزيد عني وعن شغفي بصناعة الويب.
            </p>
            <a href="/about" class="btn-explore">تعرف علي أكثر</a>
        </div>
    </section>
</body>
</html>
