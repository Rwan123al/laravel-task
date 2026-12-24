<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome · Task 3-1</title>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    <div class="welcome-page">

        <div class="welcome-content">
            <span class="eyebrow">Laravel Task 3-1</span>

            <h1>Notes<br><em>Controller</em></h1>

            <p class="lead">
                MVC &amp; CRUD Operations — a read-only interface for managing notes.
            </p>

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-number">07</span>
                    <span class="info-label">Methods</span>
                </div>
                <div class="info-item">
                    <span class="info-number">02</span>
                    <span class="info-label">Routes</span>
                </div>
                <div class="info-item">
                    <span class="info-number">02</span>
                    <span class="info-label">Views</span>
                </div>
            </div>

            <a href="{{ url('/dashboard') }}" class="enter-btn">
                Enter Dashboard
                <span class="btn-arrow">→</span>
            </a>

            <p class="footer">Backend Laravel · Level 1</p>
        </div>

        <div class="welcome-visual">
            <div class="visual-circle">
                <div class="visual-card">
                    <div class="visual-header">
                        <span class="visual-dot"></span>
                        <span class="visual-dot"></span>
                        <span class="visual-dot"></span>
                    </div>
                    <div class="visual-body">
                        <div class="code-line"><span class="code-key">class</span> <span class="code-class">NoteController</span></div>
                        <div class="code-line"><span class="code-brace">{</span></div>
                        <div class="code-line indent"><span class="code-key">public function</span> <span class="code-method">index</span>()</div>
                        <div class="code-line indent"><span class="code-key">public function</span> <span class="code-method">show</span>()</div>
                        <div class="code-line"><span class="code-brace">}</span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
