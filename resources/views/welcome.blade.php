<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome · Task 3-2</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('/css/welcome.css') }}">
</head>
<body>

    <div class="galaxy galaxy-1"></div>
    <div class="galaxy galaxy-2"></div>
    <div class="moon"></div>
    <div class="jupiter"></div>
    <div class="saturn"></div>

    <div class="welcome-page">

        <div class="top-bar">
            <div class="brand">
                <div class="brand-mark">N</div>
                <div class="brand-name">Notes App</div>
            </div>
            <span class="task-chip">Laravel Task 3-2 · CRUD</span>
        </div>

        <div class="welcome-main">
            <h1 class="big-title">
                <span class="welcome-word">Welcome</span>
                <span class="back-word">Back</span>
            </h1>

            <p class="description">
                A complete CRUD interface for managing your notes.
            </p>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">07</div>
                    <div class="feature-text">
                        <div class="feature-num">Methods</div>
                        <div class="feature-label">Controller</div>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">07</div>
                    <div class="feature-text">
                        <div class="feature-num">Routes</div>
                        <div class="feature-label">CRUD</div>
                    </div>
                </div>
                <div class="feature">
                    <div class="feature-icon">04</div>
                    <div class="feature-text">
                        <div class="feature-num">Views</div>
                        <div class="feature-label">Blade</div>
                    </div>
                </div>
            </div>

            <a href="{{ url('/dashboard') }}" class="cta-btn">
                Enter Dashboard
                <span class="btn-arrow">→</span>
            </a>
        </div>

        <div class="welcome-footer">
            <span>Backend Laravel · Level 1</span>
            <span>Get Alpha Bit</span>
        </div>

    </div>

</body>
</html>
