<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyPortFolio')</title>
    <style>
        :root {
            --bg-main: #0c0c0c;
            --bg-card: #161616;
            --bg-elevated: #1f1f1f;
            --accent: #f5b700;
            --accent-hover: #ffca28;
            --text-main: #f5f5f5;
            --text-muted: #a3a3a3;
            --border-subtle: #2a2a2a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.6;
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

        /* Navbar */
        header {
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            background: rgba(12, 12, 12, 0.92);
            backdrop-filter: blur(8px);
            z-index: 10;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            gap: 16px;
        }

        .brand {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--accent);
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: var(--text-muted);
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        nav a:hover {
            color: var(--accent);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.92rem;
            border: 1px solid transparent;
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

        section {
            padding: 64px 0;
            border-bottom: 1px solid var(--border-subtle);
        }

        .section-label {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: 1.8rem;
            margin-bottom: 24px;
        }

        footer {
            padding: 32px 0;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav-inner">
            <a href="#home" class="brand">MP</a>
            <nav>
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#experience">Experience</a>
                <a href="#projects">Projects</a>
                <a href="#certificates">Certificates</a>
                <a href="#contact">Contact</a>
            </nav>
            <a href="https://github.com" target="_blank" rel="noreferrer" class="btn btn-outline">GitHub</a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            Built with Laravel &middot; MyPortFolio
        </div>
    </footer>
</body>
</html>