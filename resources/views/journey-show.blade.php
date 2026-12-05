<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $journey['title'] }} — MyPortFolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #fcf7f0;
            --bg-card: #ffffff;
            --accent: #c88a00;
            --accent-hover: #a87200;
            --text-main: #1a1714;
            --text-muted: #5c554d;
            --border-subtle: #e6ddd0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            line-height: 1.65;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            max-width: 920px;
            margin: 0 auto;
            padding: 36px 24px 72px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .back-link:hover {
            color: var(--accent-hover);
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 28px;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            background: rgba(200, 138, 0, 0.12);
            color: var(--accent-hover);
            border: 1px solid rgba(200, 138, 0, 0.3);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .meta {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        h2 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        ul {
            padding-left: 20px;
            color: var(--text-muted);
        }

        li {
            margin-bottom: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 8px;
            margin-right: 10px;
        }

        .btn-primary {
            background: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-outline {
            border: 1px solid var(--border-subtle);
            background: var(--bg-main);
            color: var(--text-main);
        }

        .muted-note {
            color: var(--text-muted);
            font-size: 0.92rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('home') }}#experience" class="back-link">&larr; Back to Portfolio</a>

        <div class="card">
            <span class="badge">{{ $journey['category'] }}</span>
            <h1>{{ $journey['title'] }}</h1>
            <div class="meta">
                <strong>{{ $journey['role'] }}</strong> &middot; {{ $journey['duration'] }}
            </div>
            <p>{{ $journey['summary'] }}</p>
        </div>

        <div class="card">
            <h2>Key Highlights &amp; Responsibilities</h2>
            <ul>
                @foreach ($journey['highlights'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>

        @if (!empty($journey['projects']))
            <div class="card">
                <h2>Projects Involved</h2>
                <ul>
                    @foreach ($journey['projects'] as $proj)
                        <li>{{ $proj }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <h2>Certificate / Document</h2>
            @if (!empty($journey['certificate_file']))
                <p class="muted-note">{{ $journey['certificate_label'] }}</p>
                <a href="{{ asset('certificates/' . $journey['certificate_file']) }}" target="_blank" rel="noreferrer" class="btn btn-primary">
                    View PDF
                </a>
                <a href="{{ asset('certificates/' . $journey['certificate_file']) }}" download class="btn btn-outline">
                    Download PDF
                </a>
            @else
                <p class="muted-note">
                    No PDF attached yet. Place your PDF inside <code>public/certificates/</code> and set <code>'certificate_file' => 'your-file.pdf'</code> in <code>routes/web.php</code>.
                </p>
            @endif
        </div>
    </div>
</body>
</html>