<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AIN AMIRA — MyPortFolio')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        :root {
            --bg-main: #000000;
            --bg-card: #161616;
            --bg-elevated: #f5f5f5;
            --accent: #f5b700;
            --accent-hover: #ffca28;
            --text-main: #f5f5f5;
            --text-muted: #a3a3a3;
            --text-secondary: #a3a3a3;
            --border-subtle: #2a2a2a;
            --header-bg: rgba(12, 12, 12, 0.94);
            --hero-overlay: linear-gradient(135deg,
                    rgba(0, 0, 0, 0.78) 0%,
                    rgba(0, 0, 0, 0.65) 55%,
                    rgba(0, 0, 0, 0.82) 100%);
            --timeline-card-bg: linear-gradient(135deg, #191919, #111111);
            --timeline-border: #292929;
            --timeline-list: #b5b5b5;
            --nav-link: #d4d4d4;
            --ease-smooth: cubic-bezier(0.4, 0, 0.2, 1);
            --ease-out-expo: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html[data-theme="light"],
        :root[data-theme="light"],
        [data-theme="light"] {
            --bg-main: #f7f7f5;
            --bg-card: #ffffff;
            --bg-elevated: #eaeaea;
            --accent: #c78d00;
            --accent-hover: #a87600;
            --text-main: #141414;
            --text-muted: #525252;
            --text-secondary: #4b5563;
            --border-subtle: #e2e2dc;
            --header-bg: rgba(255, 255, 255, 0.94);
            --hero-overlay: linear-gradient(135deg,
                    rgba(247, 247, 245, 0.86) 0%,
                    rgba(247, 247, 245, 0.74) 55%,
                    rgba(247, 247, 245, 0.88) 100%);
            --timeline-card-bg: linear-gradient(135deg, #ffffff, #f3f3ef);
            --timeline-border: #deded6;
            --timeline-list: #3f3f46;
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
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.6;
            overflow-x: clip;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        a,
        button {
            touch-action: manipulation;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: min(1140px, 94vw);
            margin: 0 auto;
            padding-inline: clamp(14px, 3vw, 28px);
        }

        .page-section {
            min-height: calc(100dvh - 68px);
        }

        /* =====================================
           HEADER & NAVIGATION
        ===================================== */
        header {
            border-bottom: 1px solid var(--border-subtle);
            position: sticky;
            top: 0;
            background: var(--header-bg);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 20;
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px;
            padding-block: 8px;
            gap: clamp(10px, 2vw, 20px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            font-weight: 800;
            font-size: clamp(0.98rem, 0.35vw + 0.9rem, 1.15rem);
            letter-spacing: 0.06em;
            color: var(--accent);
            white-space: nowrap;
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .brand:hover {
            color: var(--accent-hover);
        }

        nav {
            display: flex;
            align-items: center;
            gap: clamp(10px, 1.6vw, 20px);
            flex-wrap: wrap;
            min-width: 0;
        }

        nav a {
            color: var(--nav-link);
            font-size: clamp(0.82rem, 0.2vw + 0.78rem, 0.92rem);
            font-weight: 500;
            white-space: nowrap;
            padding-block: 4px;
            transition: color 0.2s ease;
        }

        nav a:hover,
        nav a.is-active {
            color: var(--accent);
        }

        nav a.is-active {
            font-weight: 700;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: clamp(9px, 1vw, 11px) clamp(15px, 1.8vw, 20px);
            border-radius: 8px;
            font-weight: 600;
            font-size: clamp(0.85rem, 0.25vw + 0.8rem, 0.94rem);
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .btn-primary {
            background-color: var(--accent);
            color: #111111;
        }

        .btn-primary:hover {
            background-color: var(--accent-hover);
            transform: translateY(-1px);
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

        .btn-arrow {
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .btn-primary:hover .btn-arrow {
            transform: translateX(3px);
        }

        section {
            padding-block: clamp(48px, 6.5vw, 88px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .section-label {
            color: var(--accent);
            font-size: clamp(0.76rem, 0.2vw + 0.72rem, 0.86rem);
            font-weight: 700;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: clamp(1.45rem, 2.2vw + 0.9rem, 2.15rem);
            line-height: 1.2;
            margin-bottom: clamp(16px, 2.5vw, 26px);
        }

        /* =====================================
           HERO SECTION (#home)
        ===================================== */
        #home {
            position: relative;
            overflow: hidden;
            min-height: calc(100dvh - 68px);
            display: flex;
            align-items: center;
            padding-block: 0;
            isolation: isolate;
            background-color: var(--bg-main);
        }

        #home::before {
            content: "";
            position: absolute;
            inset: -24px;
            background-image: url("{{ asset('images/background.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transform: scale(1.04) translate3d(0, 0, 0);
            animation: heroBgMotion 18s ease-in-out infinite alternate;
            z-index: -2;
            pointer-events: none;
        }

        #home::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--hero-overlay);
            z-index: -1;
            pointer-events: none;
            transition: background 0.25s ease;
        }

        #home .hero {
            width: 100%;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(24px, 4vw, 56px);
            padding-block: clamp(40px, 7vw, 84px);
        }

        #home .hero-text {
            max-width: min(600px, 100%);
            min-width: 0;
        }

        #home .hero-text>* {
            opacity: 0;
            transform: translateY(18px);
            animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        #home .hero-text .badge {
            animation-delay: 0.08s;
        }

        #home .hero-text h1 {
            animation-delay: 0.18s;
        }

        #home .hero-text p {
            animation-delay: 0.28s;
        }

        #home .hero-text .hero-actions {
            animation-delay: 0.38s;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(245, 183, 0, 0.12);
            color: var(--accent);
            border: 1px solid rgba(245, 183, 0, 0.35);
            padding: 6px 14px;
            border-radius: 999px;
            font-size: clamp(0.78rem, 0.2vw + 0.74rem, 0.86rem);
            font-weight: 600;
            margin-bottom: 16px;
            max-width: 100%;
        }

        #home h1 {
            font-size: clamp(1.85rem, 3.6vw + 0.9rem, 3rem);
            line-height: 1.15;
            margin-bottom: 14px;
            overflow-wrap: anywhere;
        }

        #home h1 span {
            color: var(--accent);
        }

        #home p {
            color: var(--text-muted);
            font-size: clamp(0.92rem, 0.3vw + 0.85rem, 1.04rem);
            margin-bottom: 24px;
            max-width: 560px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        #home .hero-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex-shrink: 0;
            opacity: 0;
            animation: heroVisualEnter 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.25s forwards,
                heroFloat 5.5s ease-in-out 1.1s infinite;
        }

        #home .avatar-circle {
            width: clamp(156px, 20vw, 236px);
            aspect-ratio: 1 / 1;
            height: auto;
            border-radius: 50%;
            padding: 5px;
            background: linear-gradient(135deg, #facc15, #ca8a04);
            box-shadow: 0 0 35px rgba(250, 204, 21, 0.2);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }

        #home .hero-visual:hover .avatar-circle {
            transform: scale(1.03);
            box-shadow: 0 0 45px rgba(250, 204, 21, 0.35);
        }

        #home .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            border-radius: 50%;
            display: block;
            background-color: var(--bg-card);
        }

        #home .avatar-tag {
            margin-top: -16px;
            background-color: var(--bg-card);
            border: 1px solid var(--accent);
            color: var(--accent);
            font-family: monospace;
            font-size: clamp(0.75rem, 0.2vw + 0.7rem, 0.86rem);
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
            z-index: 2;
            white-space: nowrap;
            transition: background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease;
        }

        @keyframes heroBgMotion {
            0% {
                transform: scale(1.03) translate3d(-10px, -8px, 0);
            }

            50% {
                transform: scale(1.08) translate3d(8px, 6px, 0);
            }

            100% {
                transform: scale(1.11) translate3d(12px, -6px, 0);
            }
        }

        @keyframes heroFadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes heroVisualEnter {
            from {
                opacity: 0;
                transform: scale(0.94);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes heroFloat {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes gentleReveal {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =====================================
           CARDS & GRIDS
        ===================================== */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(14px, 2vw, 22px);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: clamp(14px, 2vw, 22px);
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: clamp(16px, 2.2vw, 24px);
            min-width: 0;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--accent);
            background: rgba(245, 183, 0, 0.12);
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .card h3 {
            margin-bottom: 8px;
            font-size: clamp(1.02rem, 0.4vw + 0.92rem, 1.2rem);
        }

        .card p {
            color: var(--text-muted);
            font-size: clamp(0.88rem, 0.2vw + 0.84rem, 0.96rem);
            margin-bottom: 14px;
        }

        .card-link {
            color: var(--accent);
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* =====================================
           COMPACT TIMELINE WITH LEFT YEAR LABELS
        ===================================== */
        #experience {
            position: relative;
            overflow: hidden;
            padding-block: clamp(52px, 7vw, 96px);
            border-bottom: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.08));
            background-color: var(--bg-main, #070707);
            color: var(--text-main, #f5f5f5);
            isolation: isolate;
            --tl-trace-primary: rgba(245, 183, 0, 0.22);
            --tl-trace-secondary: rgba(255, 255, 255, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(245, 183, 0, 0.28), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(234, 179, 8, 0.18), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.09), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(7, 7, 7, 0.72) 0%,
                    rgba(7, 7, 7, 0.22) 28%,
                    rgba(7, 7, 7, 0.28) 72%,
                    rgba(7, 7, 7, 0.84) 100%);
            --tl-card-bg: rgba(16, 16, 19, 0.9);
            --tl-text: var(--text-main, #f5f5f5);
            --tl-muted: var(--text-muted, #c7c7cf);
            --tl-border: var(--timeline-border, rgba(255, 255, 255, 0.11));
        }

        :root[data-theme="light"] #experience,
        [data-theme="light"] #experience {
            background-color: var(--bg-main, #f6f7f9);
            color: var(--text-main, #141619);
            --tl-trace-primary: rgba(217, 155, 0, 0.23);
            --tl-trace-secondary: rgba(20, 22, 25, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(217, 155, 0, 0.24), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(202, 138, 4, 0.14), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.08), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(246, 247, 249, 0.82) 0%,
                    rgba(246, 247, 249, 0.44) 28%,
                    rgba(246, 247, 249, 0.5) 72%,
                    rgba(246, 247, 249, 0.88) 100%);
            --tl-card-bg: rgba(255, 255, 255, 0.92);
            --tl-text: var(--text-main, #141619);
            --tl-muted: var(--text-muted, #4b5563);
            --tl-border: var(--border-subtle, rgba(20, 22, 25, 0.12));
        }

        #experience::before {
            content: "";
            position: absolute;
            inset: -24px;
            z-index: -2;
            pointer-events: none;
            background-image:
                repeating-linear-gradient(42deg,
                    transparent 0 46px,
                    var(--tl-trace-primary) 46px 48.5px,
                    transparent 48.5px 132px),
                repeating-linear-gradient(-48deg,
                    transparent 0 68px,
                    var(--tl-trace-secondary) 68px 70px,
                    transparent 70px 176px),
                var(--tl-glow);
            transform: scale(1.03) translate3d(0, 0, 0);
            animation: experienceTraceDrift 20s var(--ease-smooth) infinite alternate;
        }

        #experience::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: var(--tl-vignette);
            transition: background 0.3s var(--ease-smooth);
        }

        #experience>.container {
            position: relative;
            width: 100%;
        }

        .timeline {
            position: relative;
            max-width: 1120px;
            margin: 28px auto 0;
            padding-left: 150px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 126px;
            top: 6px;
            bottom: 6px;
            width: 2px;
            background: linear-gradient(to bottom,
                    transparent,
                    var(--accent) 8%,
                    rgba(245, 183, 0, 0.32) 90%,
                    transparent);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 18px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-year {
            position: absolute;
            right: calc(100% + 36px);
            top: 18px;
            width: 100px;
            color: var(--accent);
            font-size: 0.86rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            font-variant-numeric: tabular-nums;
            text-align: right;
            white-space: nowrap;
        }

        .timeline-dot {
            position: absolute;
            left: -28px;
            top: 21px;
            width: 12px;
            height: 12px;
            background: var(--accent);
            border: 2px solid var(--bg-main);
            border-radius: 50%;
            box-shadow:
                0 0 0 2px var(--accent),
                0 0 10px rgba(245, 183, 0, 0.35);
            z-index: 2;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .timeline-content {
            position: relative;
            padding: 16px 20px;
            background: var(--tl-card-bg);
            border: 1px solid var(--tl-border);
            color: var(--tl-text);
            border-radius: 10px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            transition:
                transform 0.25s ease,
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                background-color 0.3s var(--ease-smooth),
                color 0.3s var(--ease-smooth);
        }

        .timeline-content::before {
            content: "";
            position: absolute;
            top: 0;
            left: 20px;
            width: 36px;
            height: 2px;
            background: var(--accent);
        }

        .timeline-content:hover {
            transform: translateX(4px);
            border-color: rgba(245, 183, 0, 0.55);
            box-shadow:
                0 8px 22px rgba(0, 0, 0, 0.22),
                0 0 16px rgba(245, 183, 0, 0.06);
        }

        .timeline-item:hover .timeline-dot {
            transform: scale(1.18);
            box-shadow:
                0 0 0 3px rgba(245, 183, 0, 0.16),
                0 0 14px rgba(245, 183, 0, 0.55);
        }

        .timeline-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .timeline-head-text {
            min-width: 0;
        }

        .timeline-content .tag {
            display: inline-block;
            margin-bottom: 6px;
            padding: 3px 9px;
            color: var(--accent);
            background: rgba(245, 183, 0, 0.09);
            border: 1px solid rgba(245, 183, 0, 0.22);
            border-radius: 4px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .timeline-content h3 {
            color: var(--text-main);
            font-size: clamp(1rem, 0.35vw + 0.92rem, 1.12rem);
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.01em;
            margin-bottom: 3px;
        }

        .timeline-content .role-line {
            color: var(--accent);
            font-size: 0.84rem;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 0;
        }

        .timeline-content p,
        #experience .detail-list li {
            color: var(--tl-muted);
        }

        .timeline-content p {
            font-size: 0.88rem;
            line-height: 1.55;
            margin-bottom: 8px;
        }

        .timeline-content p:last-child {
            margin-bottom: 0;
        }

        .timeline-content .detail-list {
            padding-left: 18px;
            margin-bottom: 0;
            color: var(--timeline-list);
            font-size: 0.84rem;
            line-height: 1.55;
        }

        .timeline-content .detail-list li {
            margin-bottom: 3px;
        }

        .timeline-content .detail-list li:last-child {
            margin-bottom: 0;
        }

        .timeline-content .detail-list li::marker {
            color: var(--accent);
        }

        .timeline-logo {
            width: 76px;
            height: 76px;
            min-width: 76px;
            max-width: 76px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid rgba(245, 183, 0, 0.3);
            background: #ffffff;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.18);
        }

        .timeline-logo img {
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            display: block;
        }

        @keyframes experienceTraceDrift {
            0% {
                transform: scale(1.03) translate3d(-8px, -6px, 0);
            }

            100% {
                transform: scale(1.03) translate3d(8px, 6px, 0);
            }
        }

        /* =========================================
           ABOUT SECTION — FULL DARK & LIGHT THEME
        ========================================= */
        #about {
            position: relative;
            overflow: hidden;
            padding-block: clamp(56px, 7.5vw, 104px);
            background-color: var(--bg-main, #0c0c0e);
            color: var(--text-main, #f5f5f5);
            --about-overlay-1: rgba(12, 12, 14, 0.62);
            --about-overlay-2: rgba(12, 12, 14, 0.42);
            --about-overlay-3: rgba(12, 12, 14, 0.48);
            --about-overlay-4: rgba(12, 12, 14, 0.72);
            --about-bg-opacity: 0.68;
            --about-card-bg: rgba(18, 18, 20, 0.82);
            --about-tile-bg: rgba(26, 26, 30, 0.88);
            --about-border: var(--timeline-border, var(--border-subtle, rgba(255, 255, 255, 0.1)));
            --about-text: var(--text-main, #f5f5f5);
            --about-muted: var(--text-muted, #c7c7cf);
            --about-accent: var(--accent, #f5b700);
            --about-shadow: 0 14px 30px rgba(0, 0, 0, 0.28);
        }

        :root[data-theme="light"] #about,
        [data-theme="light"] #about {
            background-color: var(--bg-main, #f6f7f9);
            color: var(--text-main, #141619);
            --about-overlay-1: rgba(246, 247, 249, 0.78);
            --about-overlay-2: rgba(246, 247, 249, 0.58);
            --about-overlay-3: rgba(246, 247, 249, 0.64);
            --about-overlay-4: rgba(246, 247, 249, 0.84);
            --about-bg-opacity: 0.45;
            --about-card-bg: rgba(255, 255, 255, 0.86);
            --about-tile-bg: rgba(255, 255, 255, 0.94);
            --about-border: var(--border-subtle, rgba(20, 22, 25, 0.12));
            --about-text: var(--text-main, #141619);
            --about-muted: var(--text-muted, #4b5563);
            --about-accent: var(--accent, #d99b00);
            --about-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }

        #about::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background-image:
                linear-gradient(to bottom,
                    var(--about-overlay-1) 0%,
                    var(--about-overlay-2) 35%,
                    var(--about-overlay-3) 65%,
                    var(--about-overlay-4) 100%),
                var(--about-bg);
            background-position: center 45%;
            background-size: cover;
            background-repeat: no-repeat;
            opacity: var(--about-bg-opacity);
            transition: opacity 0.3s ease;
        }

        #about>.container {
            position: relative;
            z-index: 1;
        }

        #about .about-hero-grid {
            display: grid;
            grid-template-columns: minmax(270px, 0.95fr) minmax(0, 1.45fr);
            gap: clamp(16px, 2.2vw, 26px);
            align-items: stretch;
        }

        #about .about-photo-card,
        #about .about-bio-card,
        #about .about-card,
        #about .about-profile-card,
        #about .quick-info-item,
        #about .quality-card,
        #about .skill-marquee-block,
        #about .skills-matrix-panel {
            position: relative;
            background: var(--about-card-bg);
            border: 1px solid var(--about-border);
            color: var(--about-text);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            box-shadow: var(--about-shadow);
            min-width: 0;
            transition:
                transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.3s ease,
                box-shadow 0.3s ease,
                background-color 0.3s ease,
                color 0.3s ease;
        }

        #about .about-photo-card,
        #about .about-bio-card,
        #about .about-card,
        #about .about-profile-card {
            border-radius: 16px;
            padding: clamp(18px, 2.5vw, 28px);
        }

        #about .about-photo-card::before,
        #about .about-bio-card::before,
        #about .about-card::before,
        #about .about-profile-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 28px;
            width: 52px;
            height: 2.5px;
            border-radius: 0 0 4px 4px;
            background: var(--about-accent);
        }

        #about .about-photo-card:hover,
        #about .about-bio-card:hover,
        #about .about-card:hover,
        #about .about-profile-card:hover {
            transform: translateY(-4px);
            border-color: color-mix(in srgb, var(--about-accent) 55%, transparent);
            box-shadow:
                var(--about-shadow),
                0 0 20px color-mix(in srgb, var(--about-accent) 12%, transparent);
        }

        #about .about-photo-card {
            padding: 18px;
            display: flex;
            align-items: stretch;
            justify-content: center;
            min-height: 360px;
        }

        #about .about-portrait-frame {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 324px;
            border-radius: 14px;
            padding: 3px;
            background: linear-gradient(135deg, var(--about-accent), #ca8a04);
            overflow: hidden;
        }

        #about .about-portrait-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 50% 22%;
            border-radius: 11px;
            display: block;
            background: var(--bg-main, #070707);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #about .about-photo-card:hover .about-portrait-frame img {
            transform: scale(1.03);
        }

        #about .about-bio-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        #about .about-bio-card h3 {
            margin: 10px 0 4px;
            font-size: clamp(1.2rem, 1.6vw, 1.5rem);
            line-height: 1.3;
        }

        #about .about-role-sub {
            margin: 0 0 14px;
            font-size: 0.95rem;
            line-height: 1.45;
            color: var(--about-accent);
            font-weight: 600;
        }

        #about .about-bio-card p:not(.about-role-sub) {
            color: var(--about-muted);
            font-size: clamp(0.9rem, 0.25vw + 0.85rem, 0.98rem);
            line-height: 1.75;
            margin: 0 0 14px;
        }

        #about .about-bio-card p.about-bio-last {
            margin-bottom: 0;
        }

        #about .about-quick-info-block,
        #about .about-qualities-block {
            margin-top: clamp(24px, 3.5vw, 34px);
        }

        #about .about-section-subhead {
            text-align: center;
            font-size: clamp(1.25rem, 1.5vw, 1.55rem);
            margin: 0 0 20px;
            color: var(--about-text);
        }

        #about .quick-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        #about .quick-info-item {
            border-radius: 12px;
            padding: 18px 22px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        #about .quick-info-item:hover {
            border-color: color-mix(in srgb, var(--about-accent) 45%, transparent);
            transform: translateY(-2px);
        }

        #about .quick-info-label {
            font-size: 0.8rem;
            color: var(--about-muted);
        }

        #about .quick-info-value {
            font-size: clamp(0.95rem, 0.25vw + 0.88rem, 1.04rem);
            font-weight: 700;
            color: var(--about-text);
            overflow-wrap: anywhere;
        }

        #about .qualities-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        #about .quality-card {
            border-radius: 14px;
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        #about .quality-card:hover {
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--about-accent) 50%, transparent);
        }

        #about .quality-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        #about .quality-title {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--about-text);
        }

        #about .quality-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            color: var(--about-accent);
            background: color-mix(in srgb, var(--about-accent) 14%, transparent);
            border: 1px solid color-mix(in srgb, var(--about-accent) 35%, transparent);
            white-space: nowrap;
        }

        #about .quality-desc {
            margin: 0;
            font-size: 0.88rem;
            line-height: 1.6;
            color: var(--about-muted);
        }

        #about .skill-marquee-block {
            width: 100%;
            max-width: 100%;
            margin-top: clamp(24px, 3.5vw, 34px);
            border-radius: 16px;
            padding: clamp(18px, 2.5vw, 28px);
        }

        #about .skill-marquee-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        #about .skill-marquee-title {
            font-size: clamp(1.15rem, 1.1vw + 0.9rem, 1.4rem);
            margin: 0;
            color: var(--about-text);
        }

        #about .skill-controls-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        #about .skill-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        #about .skill-filter-btn,
        #about .skill-expand-btn {
            min-height: 36px;
            padding: 7px 14px;
            border-radius: 999px;
            border: 1px solid var(--about-border);
            background: var(--about-tile-bg);
            color: var(--about-muted);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        #about .skill-filter-btn:hover,
        #about .skill-filter-btn.is-active {
            border-color: var(--about-accent);
            color: #111111;
            background: var(--about-accent);
        }

        #about .skill-expand-btn {
            border-color: color-mix(in srgb, var(--about-accent) 55%, var(--about-border));
            color: var(--about-accent);
        }

        #about .skill-expand-btn:hover,
        #about .skill-expand-btn[aria-expanded="true"] {
            background: var(--about-accent);
            border-color: var(--about-accent);
            color: #111111;
        }

        #about .marquee-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #about .marquee-wrapper .marquee-viewport {
            flex: 1;
            min-width: 0;
        }

        #about .marquee-arrow {
            position: relative;
            z-index: 3;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 999px;
            border: 1px solid var(--about-border);
            background: var(--about-tile-bg);
            color: var(--about-accent);
            font-size: 1.5rem;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        #about .marquee-arrow:hover {
            transform: scale(1.06);
            border-color: var(--about-accent);
            background: var(--about-accent);
            color: #111111;
        }

        #about .marquee-viewport {
            position: relative;
            overflow: hidden;
            padding: 8px 0;
            -webkit-mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
            mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
        }

        #about .marquee-track {
            --manual-offset: 0px;
            display: flex;
            width: max-content;
            margin-left: 0;
            transform: translate3d(var(--manual-offset), 0, 0);
            animation: scrollRightToLeft 38s linear infinite;
            will-change: transform;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #about .marquee-track.is-paused,
        #about .marquee-viewport:hover .marquee-track {
            animation-play-state: paused;
        }

        #about .marquee-group {
            display: flex;
            gap: 16px;
            padding-right: 16px;
        }

        #about .skill-tile {
            width: 160px;
            flex-shrink: 0;
            background: var(--about-tile-bg);
            border: 1px solid var(--about-border);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease, opacity 0.25s ease;
        }

        #about .skill-tile:hover {
            transform: translateY(-5px);
            border-color: var(--about-accent);
            box-shadow:
                var(--about-shadow),
                0 0 16px color-mix(in srgb, var(--about-accent) 18%, transparent);
        }

        #about .skill-img-slot {
            width: 100%;
            height: 82px;
            border-radius: 8px;
            border: 1px dashed color-mix(in srgb, var(--about-accent) 45%, transparent);
            background: color-mix(in srgb, var(--about-accent) 6%, transparent);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 10px;
        }

        #about .skill-img-slot img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 6px;
            display: block;
        }

        #about .skill-name {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--about-text);
            line-height: 1.3;
        }

        #about .skill-cat {
            font-size: 0.75rem;
            color: var(--about-accent);
            margin-top: 4px;
        }

        #about .skill-percent-pill {
            margin-top: 6px;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            color: var(--about-text);
            background: color-mix(in srgb, var(--about-accent) 16%, transparent);
        }

        #about .skill-tile.is-dimmed {
            opacity: 0.22;
            transform: scale(0.96);
        }

        #about .skills-matrix-panel {
            margin-top: 22px;
            border-radius: 14px;
            padding: 22px;
            background: var(--about-tile-bg);
            animation: aboutPanelFade 0.25s ease;
        }

        @keyframes aboutPanelFade {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #about .skills-matrix-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--about-border);
        }

        #about .skills-matrix-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--about-text);
        }

        #about .skills-matrix-meta {
            font-size: 0.82rem;
            color: var(--about-muted);
        }

        #about .skills-matrix-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 235px), 1fr));
            gap: 14px;
        }

        #about .skill-detail-card {
            background: var(--about-card-bg);
            border: 1px solid var(--about-border);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        #about .skill-detail-card:hover {
            border-color: var(--about-accent);
            transform: translateY(-2px);
        }

        #about .skill-detail-card.is-hidden {
            display: none;
        }

        #about .skill-detail-top {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #about .skill-detail-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid var(--about-border);
            background: var(--about-tile-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        #about .skill-detail-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
        }

        #about .skill-detail-info {
            flex: 1;
            min-width: 0;
        }

        #about .skill-detail-name {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--about-text);
            line-height: 1.25;
        }

        #about .skill-detail-role {
            display: block;
            font-size: 0.74rem;
            color: var(--about-muted);
        }

        #about .skill-detail-pct {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--about-accent);
            white-space: nowrap;
        }

        #about .skill-progress-track {
            width: 100%;
            height: 7px;
            border-radius: 999px;
            background: color-mix(in srgb, var(--about-muted) 22%, transparent);
            overflow: hidden;
        }

        #about .skill-progress-fill {
            height: 100%;
            width: var(--pct, 0%);
            border-radius: 999px;
            background: linear-gradient(90deg, var(--about-accent), #eab308);
            transition: width 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @keyframes scrollRightToLeft {
            0% {
                transform: translate3d(var(--manual-offset), 0, 0);
            }

            100% {
                transform: translate3d(calc(var(--manual-offset) - 50%), 0, 0);
            }
        }

        /* =====================================
           EDUCATION SECTION (#education)
        ===================================== */
        .education-section {
            position: relative;
            overflow: hidden;
            min-height: clamp(460px, 90svh, 960px);
            display: flex;
            align-items: center;
            padding-block: clamp(40px, 6vw, 96px);
            border-bottom: 1px solid var(--border-subtle);
            background-color: var(--bg-main);
            isolation: isolate;
        }

        .education-section::before {
            content: "";
            position: absolute;
            inset: clamp(-28px, -2.5vw, -14px);
            z-index: -2;
            pointer-events: none;
            background-image: url("{{ asset('images/education.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transform: scale(1.04) translate3d(0, 0, 0);
            animation: heroBgMotion 18s var(--ease-smooth) infinite alternate;
        }

        .education-section::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: var(--hero-overlay);
            transition: background 0.3s var(--ease-smooth);
        }

        .education-section .container {
            width: 100%;
            max-width: min(1200px, 94vw);
            padding-inline: clamp(14px, 3vw, 32px);
        }

        .education-header {
            text-align: center;
            max-width: min(760px, 100%);
            margin: 0 auto clamp(22px, 3.8vw, 48px);
        }

        .education-main-title {
            font-size: clamp(1.5rem, 2.8vw + 0.85rem, 2.9rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
            color: var(--text-main);
            margin-bottom: clamp(6px, 1vw, 12px);
            animation: gentleReveal 0.7s var(--ease-out-expo) 0.06s both;
        }

        .education-subtitle {
            font-size: clamp(0.86rem, 0.45vw + 0.76rem, 1.05rem);
            line-height: 1.6;
            color: var(--text-muted);
            animation: gentleReveal 0.8s var(--ease-out-expo) 0.14s both;
        }

        .education-note {
            margin-top: 8px;
            font-size: clamp(0.8rem, 0.3vw + 0.75rem, 0.92rem);
            color: var(--accent);
        }

        .education-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr));
            gap: clamp(14px, 2.2vw, 28px);
            align-items: stretch;
        }

        .edu-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-width: 0;
            background: var(--timeline-card-bg);
            border: 1px solid var(--timeline-border);
            border-radius: clamp(12px, 1.4vw, 16px);
            padding: clamp(18px, 2.5vw, 34px) clamp(14px, 2vw, 26px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28);
            transition:
                transform 0.32s var(--ease-out-expo),
                border-color 0.3s var(--ease-smooth),
                box-shadow 0.32s var(--ease-out-expo);
            animation: gentleReveal 0.75s var(--ease-out-expo) var(--edu-delay, 0s) both;
        }

        .edu-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: clamp(36px, 5vw, 54px);
            height: 2px;
            background: var(--accent);
            transition: width 0.35s var(--ease-out-expo);
        }

        .edu-card:hover {
            transform: translateY(-6px);
            border-color: rgba(245, 183, 0, 0.55);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.35), 0 0 22px rgba(245, 183, 0, 0.1);
        }

        .edu-card:hover::before {
            width: clamp(56px, 8vw, 84px);
        }

        .edu-logo-box {
            width: clamp(64px, 7.5vw, 98px);
            aspect-ratio: 1 / 1;
            height: auto;
            border-radius: clamp(10px, 1.1vw, 14px);
            border: 1px solid rgba(245, 183, 0, 0.3);
            background: #ffffff;
            padding: clamp(6px, 0.7vw, 9px);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: clamp(12px, 1.6vw, 18px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.24);
            transition: transform 0.32s var(--ease-out-expo), border-color 0.25s ease;
        }

        .edu-card:hover .edu-logo-box {
            transform: scale(1.06) translateY(-2px);
            border-color: var(--accent);
        }

        .edu-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .edu-title {
            font-size: clamp(1rem, 0.85vw + 0.85rem, 1.38rem);
            font-weight: 700;
            line-height: 1.25;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .edu-program {
            font-size: clamp(0.84rem, 0.35vw + 0.78rem, 0.96rem);
            line-height: 1.45;
            color: var(--text-muted);
            margin-bottom: clamp(10px, 1.4vw, 16px);
        }

        .edu-period {
            font-size: clamp(0.8rem, 0.3vw + 0.74rem, 0.92rem);
            font-weight: 700;
            color: var(--accent);
            margin-top: auto;
            margin-bottom: clamp(12px, 1.8vw, 18px);
        }

        .edu-details-btn {
            padding: clamp(8px, 0.9vw, 10px) clamp(14px, 1.6vw, 20px);
            font-size: clamp(0.82rem, 0.25vw + 0.78rem, 0.9rem);
        }

        /* Education Modal */
        .edu-modal[hidden] {
            display: none;
        }

        .edu-modal {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(72px, 9svh, 110px) clamp(12px, 3vw, 28px) clamp(24px, 4.5svh, 48px);
        }

        .edu-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.76);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            animation: gentleReveal 0.22s ease both;
        }

        .edu-modal-dialog {
            position: relative;
            z-index: 2;
            width: min(660px, 95vw);
            max-height: 100%;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
            overscroll-behavior: contain;
            scrollbar-width: none;
            -ms-overflow-style: none;
            background-color: var(--bg-card, #141414);
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
            border-radius: clamp(14px, 1.6vw, 18px);
            padding: 0 clamp(18px, 3.2vw, 32px) clamp(28px, 5vw, 52px);
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.75);
            animation: heroVisualEnter 0.3s var(--ease-out-expo) both;
        }

        .edu-modal-dialog::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .edu-modal-dialog::before {
            content: "";
            position: sticky;
            top: 0;
            display: block;
            width: 100%;
            height: 3px;
            background: var(--accent);
            z-index: 10;
        }

        .edu-modal-header {
            position: sticky;
            top: 3px;
            z-index: 9;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding-top: clamp(16px, 2.5vw, 26px);
            padding-bottom: 14px;
            margin-bottom: 14px;
            background-color: var(--bg-card, #141414);
            border-bottom: 1px solid var(--border-subtle);
        }

        .edu-modal-close {
            flex-shrink: 0;
            width: 36px;
            height: 36px;
            border-radius: 999px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-subtle);
            color: var(--text-muted);
            font-size: 1.35rem;
            line-height: 1;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }

        .edu-modal-close:hover {
            background: rgba(245, 183, 0, 0.14);
            border-color: rgba(245, 183, 0, 0.45);
            color: var(--accent);
            transform: rotate(90deg);
        }

        .edu-modal-title {
            font-size: clamp(1.15rem, 1.4vw + 0.9rem, 1.65rem);
            font-weight: 800;
            letter-spacing: -0.015em;
            margin-bottom: 4px;
        }

        .edu-modal-badge {
            font-size: clamp(0.82rem, 0.25vw + 0.78rem, 0.9rem);
            font-weight: 600;
            color: var(--accent);
            line-height: 1.4;
        }

        .edu-modal-summary {
            color: var(--text-muted);
            font-size: clamp(0.86rem, 0.3vw + 0.8rem, 0.94rem);
            margin-bottom: 16px;
        }

        .edu-modal-highlight {
            background: linear-gradient(135deg, rgba(245, 183, 0, 0.12), rgba(245, 183, 0, 0.04));
            border: 1px solid rgba(245, 183, 0, 0.24);
            border-left: 3.5px solid var(--accent);
            border-radius: 10px;
            padding: clamp(11px, 1.5vw, 15px) clamp(14px, 2vw, 18px);
            margin-bottom: 16px;
        }

        .edu-modal-highlight-label {
            font-weight: 700;
            font-size: 0.84rem;
            letter-spacing: 0.02em;
            color: var(--accent);
            margin-bottom: 4px;
        }

        .edu-modal-highlight-value {
            font-size: clamp(0.86rem, 0.25vw + 0.8rem, 0.94rem);
            color: var(--text-main);
            line-height: 1.5;
        }

        .edu-modal-block {
            margin-bottom: 18px;
        }

        .edu-modal-block h4 {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .edu-modal-block p {
            font-size: clamp(0.86rem, 0.25vw + 0.8rem, 0.94rem);
            color: var(--text-muted);
            line-height: 1.68;
        }

        .edu-dropdown-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .edu-cert-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid rgba(245, 183, 0, 0.28);
            border-radius: 10px;
            background: rgba(245, 183, 0, 0.09);
            color: var(--text-main);
            font-size: clamp(0.88rem, 0.25vw + 0.82rem, 0.96rem);
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.22s ease, border-color 0.22s ease, transform 0.2s ease;
        }

        .edu-cert-toggle:hover,
        .edu-cert-toggle[aria-expanded="true"] {
            background: rgba(245, 183, 0, 0.16);
            border-color: var(--accent);
        }

        .edu-toggle-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .edu-toggle-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-grid;
            place-items: center;
            background: rgba(245, 183, 0, 0.16);
            color: var(--accent);
            border: 1px solid rgba(245, 183, 0, 0.32);
            flex-shrink: 0;
        }

        .edu-toggle-count {
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--accent);
            background: rgba(0, 0, 0, 0.35);
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid rgba(245, 183, 0, 0.25);
            flex-shrink: 0;
        }

        .edu-toggle-chevron {
            color: var(--accent);
            font-size: 0.85rem;
            flex-shrink: 0;
            transition: transform 0.28s var(--ease-out-expo);
        }

        .edu-cert-toggle[aria-expanded="true"] .edu-toggle-chevron {
            transform: rotate(180deg);
        }

        .edu-cert-panel {
            display: grid;
            grid-template-rows: 1fr;
            opacity: 1;
            transition: grid-template-rows 0.32s var(--ease-out-expo), opacity 0.25s ease;
        }

        .edu-cert-panel.is-collapsed {
            grid-template-rows: 0fr;
            opacity: 0;
            pointer-events: none;
        }

        .edu-cert-panel-inner {
            overflow: hidden;
            display: grid;
            gap: 7px;
            padding-top: 2px;
            padding-bottom: 4px;
        }

        .edu-cert-row {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-subtle);
            border-radius: 9px;
            overflow: hidden;
            transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        }

        .edu-cert-row:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(245, 183, 0, 0.42);
        }

        .edu-cert-link {
            width: 100%;
            background: transparent;
            border: 0;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            text-align: left;
            text-decoration: none;
            color: var(--text-main);
            cursor: pointer;
            font-family: inherit;
        }

        .edu-cert-main {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .edu-cert-badge {
            flex-shrink: 0;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 2px 7px;
            border-radius: 5px;
            background: rgba(245, 183, 0, 0.14);
            color: var(--accent);
            border: 1px solid rgba(245, 183, 0, 0.28);
        }

        .edu-cert-title {
            font-size: clamp(0.84rem, 0.25vw + 0.78rem, 0.9rem);
            color: var(--text-main);
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .edu-cert-status {
            flex-shrink: 0;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--accent);
            transition: transform 0.22s ease;
        }

        .edu-cert-row:hover .edu-cert-title {
            color: var(--accent);
        }

        .edu-cert-row:hover .edu-cert-status {
            transform: translate(2px, -2px);
        }

        .edu-cert-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: clamp(0.84rem, 0.25vw + 0.78rem, 0.9rem);
            color: var(--text-main);
        }

        /* =====================================
           EDUCATION ACHIEVEMENT AUTO-GALLERY
        ===================================== */
        .edu-gallery-block {
            margin-top: clamp(24px, 3.8vw, 48px);
            padding: clamp(14px, 2.2vw, 28px);
            border-radius: clamp(12px, 1.4vw, 16px);
            background: var(--timeline-card-bg);
            border: 1px solid var(--timeline-border);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24);
        }

        .edu-gallery-block--flush {
            margin-top: 0 !important;
        }

        .edu-gallery-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .edu-gallery-title {
            font-size: clamp(1.05rem, 1.1vw + 0.85rem, 1.4rem);
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
        }

        .edu-gallery-sub {
            font-size: 0.86rem;
            color: var(--text-muted);
            margin: 0;
        }

        .edu-gallery-wrapper {
            display: flex;
            align-items: center;
            gap: clamp(6px, 1vw, 12px);
        }

        .edu-gallery-arrow {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 999px;
            border: 1px solid var(--border-subtle);
            background: var(--bg-card);
            color: var(--accent);
            font-size: 1.4rem;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .edu-gallery-arrow:hover {
            transform: scale(1.06);
            border-color: var(--accent);
            background: var(--accent);
            color: #111111;
        }

        .edu-gallery-viewport {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            padding: 6px 0;
            -webkit-mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
            mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
        }

        .edu-gallery-track {
            --edu-manual-offset: 0px;
            display: flex;
            width: max-content;
            transform: translate3d(var(--edu-manual-offset), 0, 0);
            animation: eduGalleryScroll 34s linear infinite;
            will-change: transform;
            transition: transform 0.35s var(--ease-out-expo);
        }

        .edu-gallery-track--fast {
            animation-duration: 115s !important;
        }

        .edu-gallery-viewport:hover .edu-gallery-track {
            animation-play-state: paused;
        }

        .edu-gallery-group {
            display: flex;
            gap: 16px;
            padding-right: 16px;
        }

        .edu-photo-card {
            width: clamp(190px, 24vw, 250px);
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .edu-photo-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.28);
        }

        .edu-photo-frame {
            width: 100%;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: var(--bg-main);
        }

        .edu-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .edu-photo-card:hover .edu-photo-frame img {
            transform: scale(1.04);
        }

        @keyframes eduGalleryScroll {
            0% {
                transform: translate3d(var(--edu-manual-offset), 0, 0);
            }

            100% {
                transform: translate3d(calc(var(--edu-manual-offset) - 50%), 0, 0);
            }
        }

        /* =========================================
           PROJECTS SHOWCASE & POPUP (DARK & LIGHT)
        ========================================= */
        #projects {
            position: relative;
            overflow: hidden;
            padding-block: clamp(52px, 7vw, 96px);
            border-bottom: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.08));
            background-color: var(--bg-main, #070707);
            color: var(--text-main, #f5f5f5);
            isolation: isolate;
            --tl-trace-primary: rgba(245, 183, 0, 0.22);
            --tl-trace-secondary: rgba(255, 255, 255, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(245, 183, 0, 0.28), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(234, 179, 8, 0.18), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.09), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(7, 7, 7, 0.72) 0%,
                    rgba(7, 7, 7, 0.22) 28%,
                    rgba(7, 7, 7, 0.28) 72%,
                    rgba(7, 7, 7, 0.84) 100%);
            --tl-card-bg: rgba(16, 16, 19, 0.9);
            --tl-text: var(--text-main, #f5f5f5);
            --tl-muted: var(--text-muted, #c7c7cf);
            --tl-border: var(--timeline-border, rgba(255, 255, 255, 0.11));
            transition: background-color 0.3s var(--ease-smooth), color 0.3s var(--ease-smooth), border-color 0.25s ease;
        }

        :root[data-theme="light"] #projects,
        [data-theme="light"] #projects {
            background-color: var(--bg-main, #f6f7f9);
            color: var(--text-main, #141619);
            --tl-trace-primary: rgba(217, 155, 0, 0.23);
            --tl-trace-secondary: rgba(20, 22, 25, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(217, 155, 0, 0.24), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(202, 138, 4, 0.14), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.08), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(246, 247, 249, 0.82) 0%,
                    rgba(246, 247, 249, 0.44) 28%,
                    rgba(246, 247, 249, 0.5) 72%,
                    rgba(246, 247, 249, 0.88) 100%);
            --tl-card-bg: rgba(255, 255, 255, 0.92);
            --tl-text: var(--text-main, #141619);
            --tl-muted: var(--text-muted, #4b5563);
            --tl-border: var(--border-subtle, rgba(20, 22, 25, 0.12));
        }

        #projects::before {
            content: "";
            position: absolute;
            inset: -24px;
            z-index: -2;
            pointer-events: none;
            background-image:
                repeating-linear-gradient(42deg,
                    transparent 0 46px,
                    var(--tl-trace-primary) 46px 48.5px,
                    transparent 48.5px 132px),
                repeating-linear-gradient(-48deg,
                    transparent 0 68px,
                    var(--tl-trace-secondary) 68px 70px,
                    transparent 70px 176px),
                var(--tl-glow);
            transform: scale(1.03) translate3d(0, 0, 0);
            animation: experienceTraceDrift 20s var(--ease-smooth) infinite alternate;
        }

        #projects::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: var(--tl-vignette);
            transition: background 0.3s var(--ease-smooth);
        }

        #projects>.container {
            position: relative;
            width: 100%;
            z-index: 1;
        }

        #projects .proj-sub {
            color: var(--tl-muted);
            font-size: 0.92rem;
            margin: -12px 0 28px;
        }

        #projects .proj-muted {
            color: var(--tl-muted);
            font-size: 0.94rem;
            line-height: 1.65;
        }

        #projects .proj-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        #projects .proj-card {
            position: relative;
            display: flex;
            flex-direction: column;
            text-align: left;
            background: var(--tl-card-bg);
            border: 1px solid var(--tl-border);
            border-radius: 14px;
            color: var(--tl-text);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            overflow: hidden;
            cursor: pointer;
            padding: 0;
            min-width: 0;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
            transition:
                transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                border-color 0.25s ease,
                box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                background-color 0.3s var(--ease-smooth),
                color 0.3s var(--ease-smooth);
        }

        #projects .proj-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 20px;
            width: 44px;
            height: 2px;
            background: var(--accent);
            z-index: 2;
            transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #projects .proj-card:hover,
        #projects .proj-card.is-featured {
            border-color: rgba(245, 183, 0, 0.55);
        }

        #projects .proj-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.32), 0 0 18px rgba(245, 183, 0, 0.08);
        }

        #projects .proj-card:hover::before {
            width: 68px;
        }

        #projects .proj-thumb {
            width: 100%;
            aspect-ratio: 16 / 10;
            background: var(--bg-card);
            display: grid;
            place-items: center;
            overflow: hidden;
            padding: 12px;
        }

        #projects .proj-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        #projects .proj-card:hover .proj-thumb img {
            transform: scale(1.03);
        }

        #projects .proj-card-title {
            padding: 14px 18px 18px;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.4;
            color: var(--tl-text);
        }

        #projects .proj-dialog {
            position: fixed;
            margin: auto;
            max-width: 820px;
            width: calc(100% - 28px);
            max-height: calc(100dvh - 32px);
            overflow-y: auto;
            background: var(--bg-card);
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: clamp(18px, 3vw, 28px);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.55);
            opacity: 0;
            transform: translateY(10px) scale(0.98);
            transition:
                opacity 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                overlay 0.25s ease allow-discrete,
                display 0.25s ease allow-discrete;
        }

        #projects .proj-dialog[open] {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        @starting-style {
            #projects .proj-dialog[open] {
                opacity: 0;
                transform: translateY(10px) scale(0.98);
            }
        }

        #projects .proj-dialog::backdrop {
            background: rgba(0, 0, 0, 0.72);
            backdrop-filter: blur(6px);
            opacity: 0;
            transition:
                opacity 0.25s ease,
                overlay 0.25s ease allow-discrete,
                display 0.25s ease allow-discrete;
        }

        #projects .proj-dialog[open]::backdrop {
            opacity: 1;
        }

        @starting-style {
            #projects .proj-dialog[open]::backdrop {
                opacity: 0;
            }
        }

        #projects .proj-dialog-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 24px;
            align-items: center;
        }

        #projects .proj-media-col {
            display: flex;
            flex-direction: column;
            gap: 12px;
            min-width: 0;
        }

        #projects .proj-dialog-img {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-main);
            border: 1px solid var(--border-subtle);
            display: grid;
            place-items: center;
        }

        #projects .proj-dialog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        #projects .proj-under-title {
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1.35;
            color: var(--text-main);
        }

        #projects .proj-close {
            position: sticky;
            float: right;
            top: 0;
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: rgba(245, 183, 0, 0.1);
            border: 1px solid rgba(245, 183, 0, 0.25);
            color: var(--text-main);
            font-size: 1.35rem;
            line-height: 1;
            display: grid;
            place-items: center;
            cursor: pointer;
            z-index: 5;
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.25s ease;
        }

        #projects .proj-close:hover {
            background: rgba(245, 183, 0, 0.18);
            color: var(--accent);
            transform: rotate(90deg);
        }

        #projects .proj-tech-heading {
            margin-top: 16px;
            margin-bottom: 10px;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-main);
        }

        #projects .proj-tech-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        #projects .proj-tech-chip {
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #ffffff;
            background: #3b49df;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        #projects .proj-tech-chip:hover {
            transform: translateY(-1px);
            opacity: 0.92;
        }

        #projects .proj-tech-chip:nth-child(1) {
            background: #ef4444;
            color: #ffffff;
        }

        #projects .proj-tech-chip:nth-child(2) {
            background: #818cf8;
            color: #ffffff;
        }

        #projects .proj-tech-chip:nth-child(3) {
            background: #0e7490;
            color: #ffffff;
        }

        #projects .proj-tech-chip:nth-child(4) {
            background: #ea580c;
            color: #ffffff;
        }

        #projects .proj-tech-chip:nth-child(5) {
            background: #0284c7;
            color: #ffffff;
        }

        #projects .proj-tech-chip:nth-child(6) {
            background: #facc15;
            color: #111111;
        }

        #projects .proj-yt-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 18px;
            border-radius: 10px;
            background: #1d8cf8;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        #projects .proj-yt-btn:hover {
            transform: translateY(-2px);
            opacity: 0.92;
        }

        /* =========================================
           CONTACT SECTION
        ========================================= */
        #contact {
            position: relative;
            overflow: hidden;
            padding-block: clamp(56px, 7.5vw, 104px);
            border-bottom: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.08));
            background-color: var(--bg-main, #070707);
            color: var(--text-main, #f5f5f5);
            isolation: isolate;
            --tl-trace-primary: rgba(245, 183, 0, 0.22);
            --tl-trace-secondary: rgba(255, 255, 255, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(245, 183, 0, 0.28), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(234, 179, 8, 0.18), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.09), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(7, 7, 7, 0.72) 0%,
                    rgba(7, 7, 7, 0.22) 28%,
                    rgba(7, 7, 7, 0.28) 72%,
                    rgba(7, 7, 7, 0.84) 100%);
            transition: background-color 0.3s var(--ease-smooth, ease), color 0.3s var(--ease-smooth, ease), border-color 0.25s ease;
        }

        :root[data-theme="light"] #contact,
        [data-theme="light"] #contact {
            background-color: var(--bg-main, #f6f7f9);
            color: var(--text-main, #141619);
            --tl-trace-primary: rgba(217, 155, 0, 0.23);
            --tl-trace-secondary: rgba(20, 22, 25, 0.065);
            --tl-glow:
                radial-gradient(circle at 82% 18%, rgba(217, 155, 0, 0.24), transparent 48%),
                radial-gradient(circle at 20% 68%, rgba(202, 138, 4, 0.14), transparent 52%),
                radial-gradient(ellipse at 50% 45%, rgba(245, 158, 11, 0.08), transparent 65%);
            --tl-vignette: linear-gradient(to bottom,
                    rgba(246, 247, 249, 0.82) 0%,
                    rgba(246, 247, 249, 0.44) 28%,
                    rgba(246, 247, 249, 0.5) 72%,
                    rgba(246, 247, 249, 0.88) 100%);
        }

        #contact::before {
            content: "";
            position: absolute;
            inset: -24px;
            z-index: -2;
            pointer-events: none;
            background-image:
                repeating-linear-gradient(42deg,
                    transparent 0 46px,
                    var(--tl-trace-primary) 46px 48.5px,
                    transparent 48.5px 132px),
                repeating-linear-gradient(-48deg,
                    transparent 0 68px,
                    var(--tl-trace-secondary) 68px 70px,
                    transparent 70px 176px),
                var(--tl-glow);
            transform: scale(1.03) translate3d(0, 0, 0);
            animation: experienceTraceDrift 20s var(--ease-smooth, ease-in-out) infinite alternate;
        }

        #contact::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background: var(--tl-vignette);
            transition: background 0.3s var(--ease-smooth, ease);
        }

        #contact>.container {
            position: relative;
            width: 100%;
            z-index: 1;
        }

        .contact-header {
            text-align: center;
            max-width: 560px;
            margin: 0 auto clamp(24px, 3.5vw, 38px);
        }

        .contact-subtitle {
            margin: 10px 0 0;
            font-size: clamp(0.88rem, 0.25vw + 0.82rem, 0.98rem);
            line-height: 1.6;
            color: var(--text-secondary);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: clamp(14px, 2vw, 24px);
            align-items: stretch;
        }

        .contact-grid--centered {
            grid-template-columns: minmax(0, 460px);
            justify-content: center;
        }

        .contact-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background: var(--timeline-card-bg, var(--bg-card, #181a1f));
            border: 1px solid var(--timeline-border, var(--border-subtle, rgba(255, 255, 255, 0.08)));
            border-radius: 16px;
            padding: clamp(18px, 2.5vw, 28px) clamp(16px, 2.2vw, 24px);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .contact-card--featured {
            align-items: center;
            text-align: center;
            padding: clamp(22px, 3vw, 34px) clamp(18px, 2.5vw, 28px);
        }

        .contact-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 48px;
            height: 2px;
            background: var(--accent, #f5b700);
            border-radius: 0 0 2px 2px;
        }

        .contact-card:hover {
            transform: translateY(-3px);
            border-color: rgba(245, 183, 0, 0.55);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28), 0 0 18px rgba(245, 183, 0, 0.08);
        }

        .contact-icon-badge {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: rgba(245, 183, 0, 0.12);
            border: 1px solid rgba(245, 183, 0, 0.28);
            color: var(--accent, #f5b700);
            margin-bottom: 14px;
        }

        .contact-card h3 {
            margin: 0 0 8px;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-main, #f3f4f6);
        }

        .contact-item {
            width: 100%;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.08));
        }

        .contact-card--featured .contact-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .contact-item:last-of-type {
            border-bottom: none;
        }

        .contact-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted, #747b88);
            margin-bottom: 4px;
        }

        .contact-value-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            max-width: 100%;
        }

        .contact-card--featured .contact-value-row {
            justify-content: center;
        }

        .contact-link {
            font-weight: 600;
            font-size: 0.94rem;
            color: var(--accent, #f5b700);
            text-decoration: none;
            overflow-wrap: anywhere;
            transition: color 0.2s ease;
        }

        .contact-link:hover {
            color: var(--accent-hover, #ffca28);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .contact-address {
            font-size: 0.9rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }

        .copy-btn {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.16));
            color: var(--text-main, #e5e7eb);
            font-size: 0.78rem;
            font-weight: 600;
            min-height: 32px;
            padding: 5px 11px;
            border-radius: 6px;
            cursor: pointer;
            flex-shrink: 0;
            transition: transform 0.15s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .copy-btn:hover {
            border-color: var(--accent, #eab308);
            color: var(--accent, #eab308);
        }

        .copy-btn:active {
            transform: scale(0.97);
        }

        .copy-btn.copied {
            background: rgba(245, 183, 0, 0.14);
            border-color: var(--accent, #f5b700);
            color: var(--accent, #f5b700);
        }

        /* =========================================
           FOOTER SECTION
        ========================================= */
        .site-footer {
            width: 100%;
            background: radial-gradient(circle at 20% 0%, rgba(212, 175, 55, 0.08), transparent 45%), #09090b;
            color: #e5e7eb;
            padding: clamp(40px, 5vw, 56px) clamp(14px, 3vw, 24px) calc(28px + env(safe-area-inset-bottom));
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .footer-container {
            max-width: min(1200px, 94vw);
            margin: 0 auto;
            width: 100%;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: minmax(220px, 1.3fr) minmax(150px, 1fr) minmax(220px, 1.2fr);
            gap: 0;
            align-items: start;
        }

        .footer-col {
            min-width: 0;
            padding: 0 28px;
        }

        .footer-col:first-child {
            padding-left: 0;
        }

        .footer-col:last-child {
            padding-right: 0;
        }

        .footer-col:not(:last-child) {
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            margin-bottom: 10px;
            white-space: nowrap;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #22c55e;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-align: left;
            color: #eab308;
        }

        .footer-heading {
            margin: 0 0 14px;
            font-size: 1.05rem;
            font-weight: 600;
            color: #ffffff;
            text-align: left;
        }

        .footer-about,
        .footer-nav {
            text-align: left;
        }

        .footer-summary {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.65;
            color: #a1a1aa;
            max-width: 340px;
        }

        .footer-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .footer-nav a {
            color: #d4d4d8;
            text-decoration: none;
            font-size: 0.92rem;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .footer-nav a:hover {
            color: #eab308;
        }

        .contact-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
            font-size: 0.92rem;
        }

        .contact-row:last-child {
            margin-bottom: 0;
        }

        .contact-info {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #d4d4d8;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .contact-info a {
            color: inherit;
            text-decoration: none;
            overflow-wrap: anywhere;
            transition: color 0.2s ease;
        }

        .contact-info a:hover {
            color: #eab308;
        }

        .contact-icon {
            color: #eab308;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .footer-divider {
            border: 0;
            border-top: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.12));
            margin: 32px 0 0;
        }

        .footer-bottom--split {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: center;
            gap: 16px;
            width: 100%;
            padding: 18px 0 calc(18px + env(safe-area-inset-bottom));
        }

        .footer-spacer {
            min-width: 0;
        }

        .footer-bottom--split .copyright {
            grid-column: 2;
            margin: 0;
            font-size: clamp(0.82rem, 0.25vw + 0.78rem, 0.88rem);
            color: var(--text-muted, #a1a1aa);
            text-align: center;
        }

        .back-to-top {
            position: fixed;
            right: max(18px, env(safe-area-inset-right));
            bottom: max(18px, env(safe-area-inset-bottom));
            z-index: 50;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid var(--border-subtle, rgba(255, 255, 255, 0.16));
            background: rgba(17, 17, 20, 0.9);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: var(--text-main, #f4f4f5);
            font-size: clamp(0.82rem, 0.25vw + 0.78rem, 0.9rem);
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            touch-action: manipulation;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.45);
            opacity: 0;
            visibility: hidden;
            transform: translateY(12px);
            pointer-events: none;
            transition:
                opacity 0.22s ease,
                visibility 0.22s ease,
                transform 0.22s ease,
                border-color 0.2s ease,
                color 0.2s ease,
                background-color 0.2s ease,
                box-shadow 0.2s ease;
        }

        :root[data-theme="light"] .back-to-top,
        [data-theme="light"] .back-to-top {
            background: rgba(255, 255, 255, 0.92);
            color: #141619;
            border-color: rgba(20, 22, 25, 0.14);
        }

        .back-to-top.is-visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .back-to-top:hover,
        .back-to-top.is-visible:hover {
            transform: translateY(-2px);
            border-color: var(--accent, #eab308);
            color: var(--accent, #eab308);
            background: rgba(234, 179, 8, 0.12);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.55);
        }

        .back-to-top:focus-visible {
            outline: 2px solid var(--accent, #eab308);
            outline-offset: 2px;
        }

        .arrow-up-icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            min-width: 16px;
            flex-shrink: 0;
            stroke: currentColor;
            fill: none;
            transition: transform 0.2s ease;
        }

        .back-to-top:hover .arrow-up-icon {
            transform: translateY(-2px);
        }

        /* =====================================
           RESPONSIVE BREAKPOINTS
        ===================================== */
        @media (max-width: 960px) {
            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24px;
            }

            .footer-col {
                padding: 0;
            }

            .footer-col:not(:last-child) {
                border-right: none;
                padding-bottom: 20px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }

            .footer-col:last-child {
                grid-column: 1 / -1;
                border-bottom: none;
                padding-bottom: 0;
            }
        }

        @media (max-width: 900px) {
            #about .qualities-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 820px) {
            .grid-2,
            .grid-3,
            .contact-grid,
            #projects .proj-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            #about .about-hero-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 18px;
            }

            #about .about-photo-card {
                min-height: 0;
                padding: 14px;
            }

            #about .about-portrait-frame {
                min-height: 0;
                max-width: 390px;
                aspect-ratio: 4 / 5;
                margin: 0 auto;
            }

            #about .quick-info-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            #about .about-photo-card,
            #about .about-bio-card,
            #about .about-card,
            #about .about-profile-card,
            #about .skill-marquee-block,
            #about .skills-matrix-panel {
                padding: 18px;
            }
        }

        @media (max-width: 768px) {
            .nav-inner {
                flex-wrap: wrap;
                height: auto;
            }

            nav {
                width: 100%;
                gap: 8px 14px;
                padding-bottom: 4px;
            }

            #home {
                min-height: auto;
            }

            #home .hero {
                flex-direction: column-reverse;
                text-align: center;
                padding-block: clamp(28px, 6vw, 48px);
                gap: 24px;
            }

            #home .hero-actions {
                justify-content: center;
            }

            .timeline {
                margin-top: 20px;
                padding-left: 28px;
            }

            .timeline::before {
                left: 6px;
            }

            .timeline-item {
                margin-bottom: 16px;
            }

            .timeline-year {
                position: relative;
                top: auto;
                right: auto;
                width: auto;
                text-align: left;
                margin-bottom: 6px;
                font-size: 0.8rem;
            }

            .timeline-dot {
                left: -26px;
                top: 2px;
                width: 11px;
                height: 11px;
            }

            .timeline-content {
                padding: 14px 16px;
            }

            .timeline-logo {
                width: 56px;
                height: 56px;
                min-width: 56px;
                max-width: 56px;
                padding: 4px;
                border-radius: 8px;
            }
        }

        @media (max-width: 700px) {
            #projects .proj-dialog-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 640px) {
            .footer-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .footer-col:last-child {
                grid-column: auto;
            }

            .footer-bottom--split {
                grid-template-columns: 1fr;
                justify-items: center;
                gap: 12px;
            }

            .footer-spacer {
                display: none;
            }

            .footer-bottom--split .copyright,
            .footer-bottom--split .back-to-top {
                grid-column: 1;
                justify-self: center;
            }

            .back-to-top {
                right: max(12px, env(safe-area-inset-right));
                bottom: max(12px, env(safe-area-inset-bottom));
                padding: 8px 12px;
                font-size: 0.84rem;
            }
        }

        @media (max-width: 580px) {
            #about .qualities-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 520px) {
            #about .about-portrait-frame {
                max-width: 100%;
                aspect-ratio: 4 / 3;
            }

            #about .skill-tile {
                width: 132px;
                padding: 11px;
            }

            #about .skill-img-slot {
                height: 68px;
            }

            #about .skill-name {
                font-size: 0.82rem;
            }

            #about .marquee-arrow {
                width: 34px;
                height: 34px;
                font-size: 1.25rem;
            }
        }

        @media (max-width: 480px) {
            .timeline {
                padding-left: 24px;
            }

            .timeline::before {
                left: 5px;
            }

            .timeline-dot {
                left: -23px;
            }

            .timeline-content {
                padding: 13px 14px;
            }

            .timeline-content h3 {
                font-size: 1rem;
            }

            .edu-photo-card {
                width: 185px;
            }

            .edu-gallery-arrow {
                width: 32px;
                height: 32px;
                font-size: 1.2rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            #home::before,
            #home .hero-text>*,
            #home .hero-visual,
            #experience::before,
            #projects::before,
            #about .marquee-track,
            .edu-gallery-track {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            #about .marquee-track,
            .edu-gallery-track {
                flex-wrap: wrap;
                width: 100%;
            }

            #about .marquee-group,
            .edu-gallery-group {
                flex-wrap: wrap;
                width: 100%;
                padding-right: 0;
            }

            #about .marquee-viewport,
            .edu-gallery-viewport {
                -webkit-mask-image: none;
                mask-image: none;
            }

            .back-to-top,
            .arrow-up-icon,
            #projects .proj-card,
            #projects .proj-card::before,
            #projects .proj-thumb img,
            #projects .proj-dialog,
            #projects .proj-dialog::backdrop,
            #projects .proj-close,
            #projects .proj-tech-chip,
            #projects .proj-yt-btn {
                transition: none !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <header>
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">AIN AMIRA</a>
            <nav aria-label="Primary navigation">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
                <a href="{{ route('education') }}" class="{{ request()->routeIs('education') ? 'is-active' : '' }}">Academic & Awards</a>
                <a href="{{ route('experience') }}" class="{{ request()->routeIs('experience') ? 'is-active' : '' }}">Experience</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects') ? 'is-active' : '' }}">Projects</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            </nav>
            <button type="button" id="themeToggle" class="btn btn-outline" aria-label="Toggle light and dark mode" aria-pressed="false">
                <span id="themeIcon" aria-hidden="true">&#9728;</span>
                <span id="themeLabel"></span>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- Column 1: Brand & Summary -->
                <div class="footer-col footer-about">
                    <div class="status-badge">
                        <span class="status-dot"></span>
                        <span class="brand-name">NURUL AIN AMIRA</span>
                    </div>
                    <h3 class="footer-heading">Summary About Me</h3>
                    <p class="footer-summary">
                        A passionate student building responsive web and mobile interfaces with clean code, thoughtful UX, and practical software solutions.
                    </p>
                </div>

                <!-- Column 2: Navigation -->
                <div class="footer-col footer-nav">
                    <h3 class="footer-heading">Navigation</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('education') }}">Academic History</a></li>
                        <li><a href="{{ route('experience') }}">Experience</a></li>
                        <li><a href="{{ route('projects') }}">Projects</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact -->
                <div class="footer-col footer-contact">
                    <h3 class="footer-heading">Contact</h3>
                    <div class="contact-row">
                        <div class="contact-info">
                            <span class="contact-icon">&#9993;</span>
                            <span>nurulainamira004@gmail.com</span>
                        </div>
                        <button type="button" class="copy-btn" data-copy="nurulainamira004@gmail.com">Copy</button>
                    </div>

                    <div class="contact-row">
                        <div class="contact-info">
                            <span class="contact-icon">&#128222;</span>
                            <span>+60 11-3998 8965</span>
                        </div>
                        <button type="button" class="copy-btn" data-copy="+601139988965">Copy</button>
                    </div>

                    <div class="contact-row">
                        <div class="contact-info">
                            <span class="contact-icon">&#128049;</span>
                            <a href="https://github.com/miemieowww" target="_blank" rel="noopener noreferrer">GitHub</a>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="footer-divider" />

            <div class="footer-bottom footer-bottom--split">
                <span class="footer-spacer" aria-hidden="true"></span>
                <p class="copyright">&copy; 2026 Nurul Ain Amira. All Rights Reserved.</p>
                <button type="button" class="back-to-top" onclick="scrollToTop()" aria-label="Back to top">
                    <span>Back to top</span>
                    <svg class="arrow-up-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 19V5"></path>
                        <path d="m5 12 7-7 7 7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </footer>

    <script>
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        }

        document.querySelectorAll("[data-copy]").forEach(function(btn) {
            btn.addEventListener("click", function() {
                const value = btn.getAttribute("data-copy");
                if (!value) return;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(value).catch(function() {});
                }
                const original = btn.textContent;
                btn.textContent = "Copied";
                btn.classList.add("copied");
                setTimeout(function() {
                    btn.textContent = original;
                    btn.classList.remove("copied");
                }, 1500);
            });
        });

        (function() {
            const root = document.documentElement;
            const toggleBtn = document.getElementById("themeToggle");
            const themeIcon = document.getElementById("themeIcon");
            const themeLabel = document.getElementById("themeLabel");
            const storageKey = "ain-portfolio-theme";

            function setTheme(theme) {
                const isLight = theme === "light";

                if (isLight) {
                    root.setAttribute("data-theme", "light");
                } else {
                    root.removeAttribute("data-theme");
                }

                if (toggleBtn) {
                    toggleBtn.setAttribute("aria-pressed", String(isLight));
                }
                if (themeIcon) {
                    themeIcon.innerHTML = isLight ? "&#9790;" : "&#9728;";
                }
                if (themeLabel) {
                    themeLabel.textContent = isLight ? "Dark" : "Light";
                }
            }

            const savedTheme = localStorage.getItem(storageKey);
            setTheme(savedTheme === "light" ? "light" : "dark");

            if (toggleBtn) {
                toggleBtn.addEventListener("click", function() {
                    const currentTheme = root.getAttribute("data-theme") === "light" ? "light" : "dark";
                    const nextTheme = currentTheme === "light" ? "dark" : "light";
                    localStorage.setItem(storageKey, nextTheme);
                    setTheme(nextTheme);
                });
            }
        })();

        (function() {
            const btn = document.querySelector(".back-to-top");
            if (!btn) return;

            const updateVisibility = () => {
                btn.classList.toggle("is-visible", window.scrollY > 300);
            };

            window.addEventListener("scroll", updateVisibility, {
                passive: true
            });
            updateVisibility();
        })();
    </script>
    @stack('scripts')
</body>

</html>