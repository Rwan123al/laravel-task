<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome · Task 2-2</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <style>
        @import url('{{ url('/css/welcome.css') }}');
    </style>
</head>
<body>

    <div class="petals">
        <span class="petal petal-1"></span>
        <span class="petal petal-2"></span>
        <span class="petal petal-3"></span>
        <span class="petal petal-4"></span>
        <span class="petal petal-5"></span>
    </div>

    <div class="welcome-card">
        <div class="flower-wrap">
            <svg viewBox="0 0 120 160" xmlns="http://www.w3.org/2000/svg">
                <!-- Stem -->
                <path d="M60 150 Q58 110 60 80" stroke="#6B9E7A" stroke-width="3" fill="none" stroke-linecap="round"/>
                <!-- Left Leaf -->
                <path d="M60 120 Q35 110 30 125 Q45 130 60 120" fill="#7DB88A"/>
                <!-- Right Leaf -->
                <path d="M60 100 Q85 90 90 105 Q75 110 60 100" fill="#6B9E7A"/>
                <!-- Flower Petals -->
                <circle cx="60" cy="60" r="12" fill="#F5C6D8"/>
                <circle cx="60" cy="38" r="10" fill="#F5C6D8"/>
                <circle cx="60" cy="82" r="10" fill="#F5C6D8"/>
                <circle cx="38" cy="60" r="10" fill="#F5C6D8"/>
                <circle cx="82" cy="60" r="10" fill="#F5C6D8"/>
                <circle cx="45" cy="45" r="9" fill="#FDE6EE"/>
                <circle cx="75" cy="45" r="9" fill="#FDE6EE"/>
                <circle cx="45" cy="75" r="9" fill="#FDE6EE"/>
                <circle cx="75" cy="75" r="9" fill="#FDE6EE"/>
                <!-- Flower Center -->
                <circle cx="60" cy="60" r="8" fill="#C26B8A"/>
            </svg>
        </div>

        <span class="tagline">Get Alpha Bit</span>

        <h1>Welcome <span>Back</span></h1>

        <p class="subtitle">
            Welcome to the Notes Management Application
        </p>

        <p class="task-info">
            Laravel Task 2-2 · Relationships & Seeders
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
