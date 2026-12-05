<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cert['title'] }} | Ain Amira</title>
    <style>
        :root {
            --bg-main: #000000;
            --bg-card: #161616;
            --bg-elevated: #f5f5f5;
            --accent: #f5b700;
            --accent-hover: #ffca28;
            --text-main: #f5f5f5;
            --text-muted: #a3a3a3;
            --border-subtle: #2a2a2a;
            --header-bg: rgba(12, 12, 12, 0.94);
            --timeline-card-bg: linear-gradient(135deg, #191919, #111111);
            --timeline-border: #292929;
            --nav-link: #d4d4d4;
        }

        html[data-theme="light"] {
            --bg-main: #f7f7f5;
            --bg-card: #ffffff;
            --bg-elevated: #eaeaea;
            --accent: #c78d00;
            --accent-hover: #a87600;
            --text-main: #141414;
            --text-muted: #525252;
            --border-subtle: #e2e2dc;
            --header-bg: rgba(255, 255, 255, 0.94);
            --timeline-card-bg: linear-gradient(135deg, #ffffff, #f3f3ef);
            --timeline-border: #deded6;
            --nav-link: #27272a;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* =====================================
           HEADER & NAVIGATION (Exact Match)
        ===================================== */
        header {
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            background: var(--header-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 20;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.06em;
            color: var(--accent);
            white-space: nowrap;
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .brand:hover {
            color: var(--accent-hover);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.92rem;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--accent);
            color: #111111;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
        }

        .btn-outline {
            border-color: var(--border-subtle);
            background-color: var(--bg-card);
            color: var(--text-main);
        }

        .btn-outline:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* =====================================
           CERTIFICATE DETAIL CONTENT
        ===================================== */
        .cert-section {
            padding: 56px 0 80px;
            border-bottom: 1px solid var(--border-subtle);
        }

        .section-label {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            margin-bottom: 10px;
        }

        .tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--accent);
            background: rgba(245, 183, 0, 0.12);
            border: 1px solid rgba(245, 183, 0, 0.3);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .cert-header {
            margin-bottom: 32px;
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .cert-header h1 {
            font-size: clamp(1.8rem, 3.5vw, 2.5rem);
            line-height: 1.2;
            margin-bottom: 10px;
        }

        .cert-meta {
            color: var(--text-muted);
            font-size: 0.96rem;
        }

        .cert-meta strong {
            color: var(--accent);
        }

        /* Certificate Showcase Card (Matches Timeline Card Style) */
        .cert-showcase {
            position: relative;
            background: var(--timeline-card-bg);
            border: 1px solid var(--timeline-border);
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.28);
            opacity: 0;
            transform: translateY(18px);
            animation: fadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.12s forwards;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .cert-showcase::before {
            content: "";
            position: absolute;
            top: 0;
            left: 28px;
            width: 55px;
            height: 2px;
            background: var(--accent);
        }

        .cert-showcase:hover {
            border-color: rgba(245, 183, 0, 0.55);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.35),
                        0 0 24px rgba(245, 183, 0, 0.08);
        }

        .cert-image-wrapper {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--border-subtle);
            background: var(--bg-main);
        }

        .cert-image-wrapper img {
            width: 100%;
            max-height: 640px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            transition: transform 0.35s ease;
        }

        .cert-showcase:hover .cert-image-wrapper img {
            transform: scale(1.01);
        }

        /* Info Card */
        .cert-info-card {
            position: relative;
            background: var(--timeline-card-bg);
            border: 1px solid var(--timeline-border);
            border-radius: 14px;
            padding: 28px;
            opacity: 0;
            transform: translateY(18px);
            animation: fadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.24s forwards;
        }

        .cert-info-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 28px;
            width: 45px;
            height: 2px;
            background: var(--accent);
        }

        .cert-info-card h2 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .cert-info-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .skill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skill-pill {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent);
            background: rgba(245, 183, 0, 0.1);
            border: 1px solid rgba(245, 183, 0, 0.25);
            padding: 5px 12px;
            border-radius: 6px;
        }

        .bottom-nav {
            margin-top: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        footer {
            padding: 32px 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .cert-header,
            .cert-showcase,
            .cert-info-card {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }

        @media (max-width: 600px) {
            .cert-showcase,
            .cert-info-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container nav-inner">
            <a href="{{ url('/') }}" class="brand">AIN AMIRA</a>
            <div class="header-actions">
                <a href="{{ url('/#certificates') }}" class="btn btn-outline">&larr; Back to Certificates</a>
                <button type="button" id="themeToggle" class="btn btn-outline" aria-label="Toggle light and dark mode" aria-pressed="false">
                    <span id="themeIcon" aria-hidden="true">&#9728;</span>
                    <span id="themeLabel"></span>
                </button>
            </div>
        </div>
    </header>

    <main>
        <section class="cert-section">
            <div class="container">
                <div class="cert-header">
                    <div class="section-label">// VERIFIED CREDENTIAL</div>
                    <span class="tag">{{ $cert['category'] }}</span>
                    <h1>{{ $cert['title'] }}</h1>
                    <p class="cert-meta">
                        Issued by <strong>{{ $cert['issuer'] }}</strong> &bull; {{ $cert['date'] }}
                    </p>
                </div>

                <div class="cert-showcase">
                    <div class="cert-image-wrapper">
                        <img src="{{ asset($cert['image']) }}" alt="{{ $cert['title'] }}">
                    </div>
                </div>

                <div class="cert-info-card">
                    <h2>Credential Overview &amp; Skills Demonstrated</h2>
                    <p>{{ $cert['description'] }}</p>

                    <div class="skill-list">
                        @foreach ($cert['skills'] as $skill)
                            <span class="skill-pill">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="bottom-nav">
                    <a href="{{ url('/#certificates') }}" class="btn btn-outline">&larr; All Certificates</a>
                    <a href="{{ url('/#contact') }}" class="btn btn-primary">Contact Me &rarr;</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            &copy; {{ date('Y') }} Nurul Ain Amira Binti Zulkifli. Built with Laravel.
        </div>
    </footer>

    <script>
        (function () {
            const root = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const savedTheme = localStorage.getItem('theme');

            if (savedTheme === 'light') {
                root.setAttribute('data-theme', 'light');
                themeIcon.innerHTML = '&#9790;';
                toggleBtn.setAttribute('aria-pressed', 'true');
            }

            toggleBtn.addEventListener('click', () => {
                const isLight = root.getAttribute('data-theme') === 'light';
                if (isLight) {
                    root.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'dark');
                    themeIcon.innerHTML = '&#9728;';
                    toggleBtn.setAttribute('aria-pressed', 'false');
                } else {
                    root.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                    themeIcon.innerHTML = '&#9790;';
                    toggleBtn.setAttribute('aria-pressed', 'true');
                }
            });
        })();
    </script>
</body>

</html>