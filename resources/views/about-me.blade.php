<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me | من أنا</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,600&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4a373;
            --secondary: #faedcd;
            --accent: #ccd5ae;
            --bg-gradient: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            --text-dark: #4a4a4a;
            --pink-soft: #f8e1e7;
            --purple-soft: #e6e6fa;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-dark);
            min-height: 100vh;
        }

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


        .container {
            max-width: 900px;
            margin: 60px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }


        .profile-img-container {
            position: relative;
            margin-bottom: 30px;
        }

        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 10px 20px rgba(212, 163, 115, 0.3);
            transition: transform 0.4s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .subtitle {
            font-size: 1.1rem;
            color: #888;
            margin-bottom: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .bio {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #666;
            max-width: 700px;
            margin-bottom: 40px;
        }

        
        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .skill {
            background: linear-gradient(135deg, var(--pink-soft), var(--purple-soft));
            color: #555;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.8);
        }

        .skill:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(212, 163, 115, 0.2);
            color: var(--primary);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="/" class="navbar-brand">Lumière</a>
        <div class="nav-links">
            <a href="/">الرئيسية</a>
            <a href="/about" class="active">من أنا</a>
            <a href="/contact">تواصل معي</a>
        </div>
    </nav>

    <div class="container">
        <div class="profile-img-container">

            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" alt="Profile" class="profile-img">
        </div>

        <h1>مرحباً، أنا روان </h1>
        <p class="subtitle">مطورة ويب ومصممة واجهات</p>

        <p class="bio">
            أصنع تجارب رقمية أنيقة وعملية. أمتلك شغفاً كبيراً بكتابة الكود النظيف وتصميم الواجهات التي تترك أثراً جميلاً في نفس المستخدم. أؤمن بأن البرمجة هي مزيج من الفن والمنطق.
        </p>

        <div class="skills-container">
            <span class="skill">Laravel & PHP</span>
            <span class="skill">تصميم واجهات UI/UX</span>
            <span class="skill">HTML & CSS</span>
            <span class="skill">JavaScript</span>
            <span class="skill">قواعد البيانات</span>
        </div>
    </div>
</body>
</html>
