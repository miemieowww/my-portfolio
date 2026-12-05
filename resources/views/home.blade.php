<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AIN AMIRA — MyPortFolio</title>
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
        --hero-overlay: linear-gradient(
            135deg,
            rgba(0, 0, 0, 0.78) 0%,
            rgba(0, 0, 0, 0.65) 55%,
            rgba(0, 0, 0, 0.82) 100%
        );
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
        --hero-overlay: linear-gradient(
            135deg,
            rgba(247, 247, 245, 0.86) 0%,
            rgba(247, 247, 245, 0.74) 55%,
            rgba(247, 247, 245, 0.88) 100%
        );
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

    #home .hero-text > * {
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

    #home .badge-dot {
        width: 8px;
        height: 8px;
        flex-shrink: 0;
        background-color: #22c55e;
        border-radius: 50%;
        box-shadow: 0 0 8px #22c55e;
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
        --tl-vignette: linear-gradient(
            to bottom,
            rgba(7, 7, 7, 0.72) 0%,
            rgba(7, 7, 7, 0.22) 28%,
            rgba(7, 7, 7, 0.28) 72%,
            rgba(7, 7, 7, 0.84) 100%
        );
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
        --tl-vignette: linear-gradient(
            to bottom,
            rgba(246, 247, 249, 0.82) 0%,
            rgba(246, 247, 249, 0.44) 28%,
            rgba(246, 247, 249, 0.5) 72%,
            rgba(246, 247, 249, 0.88) 100%
        );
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
            repeating-linear-gradient(
                42deg,
                transparent 0 46px,
                var(--tl-trace-primary) 46px 48.5px,
                transparent 48.5px 132px
            ),
            repeating-linear-gradient(
                -48deg,
                transparent 0 68px,
                var(--tl-trace-secondary) 68px 70px,
                transparent 70px 176px
            ),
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

    #experience > .container {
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
        background: linear-gradient(
            to bottom,
            transparent,
            var(--accent) 8%,
            rgba(245, 183, 0, 0.32) 90%,
            transparent
        );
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

    .timeline-content .card-link {
        display: inline-flex;
        margin-top: 8px;
        color: var(--accent);
        font-size: 0.84rem;
        font-weight: 600;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .timeline-content .card-link:hover {
        color: var(--accent-hover);
        transform: translateX(3px);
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
            linear-gradient(
                to bottom,
                var(--about-overlay-1) 0%,
                var(--about-overlay-2) 35%,
                var(--about-overlay-3) 65%,
                var(--about-overlay-4) 100%
            ),
            var(--about-bg);
        background-position: center 45%;
        background-size: cover;
        background-repeat: no-repeat;
        opacity: var(--about-bg-opacity);
        transition: opacity 0.3s ease;
    }

    #about > .container {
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

    .edu-toggle-index {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        border-radius: 999px;
        display: inline-grid;
        place-items: center;
        font-size: 0.76rem;
        font-weight: 800;
        background: var(--accent);
        color: #111111;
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

    .edu-cert-trigger,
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

    .edu-cert-trigger[aria-expanded="true"] .edu-cert-status {
        transform: rotate(180deg);
    }

    .edu-cert-row:hover .edu-cert-title {
        color: var(--accent);
    }

    .edu-cert-row:hover .edu-cert-status {
        transform: translate(2px, -2px);
    }

    .edu-cert-embed-wrap {
        padding: 0 12px 12px;
        animation: gentleReveal 0.22s ease both;
    }

    .edu-cert-embed-wrap[hidden] {
        display: none;
    }

    .edu-cert-pdf {
        width: 100%;
        height: clamp(280px, 52svh, 520px);
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        display: block;
        background: #222222;
    }

    .edu-cert-img {
        width: 100%;
        max-height: clamp(280px, 52svh, 520px);
        object-fit: contain;
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        display: block;
        margin: 0 auto;
        background: #141414;
    }

    .edu-cert-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-subtle);
        border-radius: 8px;
        padding: 10px 14px;
        font-size: clamp(0.84rem, 0.25vw + 0.78rem, 0.9rem);
        color: var(--text-main);
    }

    .edu-cert-item p {
        margin: 0;
        line-height: 1.5;
    }

    .edu-cert-item .btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }

    .edu-modal-footer {
        margin-top: clamp(20px, 3vw, 32px);
        padding-bottom: 8px;
        display: flex;
        justify-content: flex-end;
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

    .edu-photo-caption {
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .edu-photo-name {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.3;
    }

    .edu-photo-meta {
        font-size: 0.76rem;
        color: var(--accent);
        font-weight: 600;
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
        --tl-vignette: linear-gradient(
            to bottom,
            rgba(7, 7, 7, 0.72) 0%,
            rgba(7, 7, 7, 0.22) 28%,
            rgba(7, 7, 7, 0.28) 72%,
            rgba(7, 7, 7, 0.84) 100%
        );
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
        --tl-vignette: linear-gradient(
            to bottom,
            rgba(246, 247, 249, 0.82) 0%,
            rgba(246, 247, 249, 0.44) 28%,
            rgba(246, 247, 249, 0.5) 72%,
            rgba(246, 247, 249, 0.88) 100%
        );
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
            repeating-linear-gradient(
                42deg,
                transparent 0 46px,
                var(--tl-trace-primary) 46px 48.5px,
                transparent 48.5px 132px
            ),
            repeating-linear-gradient(
                -48deg,
                transparent 0 68px,
                var(--tl-trace-secondary) 68px 70px,
                transparent 70px 176px
            ),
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

    #projects > .container {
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

    #projects .proj-tech-chip:nth-child(1) { background: #ef4444; color: #ffffff; }
    #projects .proj-tech-chip:nth-child(2) { background: #818cf8; color: #ffffff; }
    #projects .proj-tech-chip:nth-child(3) { background: #0e7490; color: #ffffff; }
    #projects .proj-tech-chip:nth-child(4) { background: #ea580c; color: #ffffff; }
    #projects .proj-tech-chip:nth-child(5) { background: #0284c7; color: #ffffff; }
    #projects .proj-tech-chip:nth-child(6) { background: #facc15; color: #111111; }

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
   CONTACT SECTION (PROJECT-STYLE BACKGROUND)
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
    --tl-vignette: linear-gradient(
        to bottom,
        rgba(7, 7, 7, 0.72) 0%,
        rgba(7, 7, 7, 0.22) 28%,
        rgba(7, 7, 7, 0.28) 72%,
        rgba(7, 7, 7, 0.84) 100%
    );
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
    --tl-vignette: linear-gradient(
        to bottom,
        rgba(246, 247, 249, 0.82) 0%,
        rgba(246, 247, 249, 0.44) 28%,
        rgba(246, 247, 249, 0.5) 72%,
        rgba(246, 247, 249, 0.88) 100%
    );
}

#contact::before {
    content: "";
    position: absolute;
    inset: -24px;
    z-index: -2;
    pointer-events: none;
    background-image:
        repeating-linear-gradient(
            42deg,
            transparent 0 46px,
            var(--tl-trace-primary) 46px 48.5px,
            transparent 48.5px 132px
        ),
        repeating-linear-gradient(
            -48deg,
            transparent 0 68px,
            var(--tl-trace-secondary) 68px 70px,
            transparent 70px 176px
        ),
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

#contact > .container {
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

    .contact-card .tag {
        align-self: flex-start;
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--accent, #f5b700);
        background: rgba(245, 183, 0, 0.12);
        border: 1px solid rgba(245, 183, 0, 0.28);
        border-radius: 999px;
        padding: 4px 10px;
        margin-bottom: 12px;
    }

    .contact-card h3 {
        margin: 0 0 8px;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-main, #f3f4f6);
    }

    .contact-card > p {
        margin: 0 0 16px;
        font-size: 0.92rem;
        line-height: 1.6;
        color: var(--text-secondary);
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
    footer {
        padding: 24px 0;
        text-align: center;
        color: var(--text-muted);
        font-size: 0.88rem;
    }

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

@media (max-width: 640px) {
  .back-to-top {
    right: max(12px, env(safe-area-inset-right));
    bottom: max(12px, env(safe-area-inset-bottom));
    padding: 8px 12px;
    font-size: 0.84rem;
  }
}

@media (prefers-reduced-motion: reduce) {
  .back-to-top,
  .arrow-up-icon {
    transition: none !important;
  }
}
    /* =====================================
       RESPONSIVE BREAKPOINTS (DESKTOP, TABLET, MOBILE)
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
        #home .hero-text > *,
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
</head>

<body>
    <header>
    <div class="container nav-inner">

        <a href="#home" class="brand">AIN AMIRA</a>
        <nav aria-label="Primary navigation">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#education">Academic History</a>
            <a href="#experience">Experience</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </nav>
        <button type="button" id="themeToggle" class="btn btn-outline" aria-label="Toggle light and dark mode" aria-pressed="false">
            <span id="themeIcon" aria-hidden="true">&#9728;</span>
            <span id="themeLabel"></span>
        </button>
    </div>
</header>

    <main>
        
        <section id="home">
            <div class="container hero">
                <div class="hero-text">
                    <div class="badge fade-up delay-1">
                        <span>Web &bull; Mobile &bull; Front-End Developer</span>
                    </div>
                    <h1>Hi, I'm <span>AIN AMIRA</span></h1>
                    <p>
                        <!-- I design and build clean, scalable, and practical web applications using Laravel—turning ideas into reliable digital solutions. -->
                        Web, mobile, and front-end developer with desktop and multimedia skills. An adaptable IT student turning creative ideas into clean, responsive digital solutions.
                    </p>
                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary">Explore My Work &rarr;</a>
                        <a href="#contact" class="btn btn-outline">Contact Me</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="avatar-circle">
                        <img src="{{ asset('images/ainPicFormal.png') }}" alt="Ain Amira">
                    </div>
                    <span class="avatar-tag">NURUL AIN AMIRA BINTI ZULKIFLI</span>
                </div>
            </div>
        </section>

        <section id="about" style="--about-bg: url('{{ asset('images/ainnn.jpg') }}');">
    <div class="container">
        <div class="section-label">// ABOUT ME</div>
        <h2 class="section-title">Behind the Code</h2>

        <!-- Top Intro: Portrait Left + Bio Right -->
        <div class="about-hero-grid">
            <div class="card about-photo-card">
                <div class="about-portrait-frame">
                    <img src="{{ asset('images/ainnn.jpg') }}" alt="Nurul Ain Amira Binti Zulkifli">
                </div>
            </div>

            <div class="card about-bio-card">
                <span class="tag">About Me</span>
                <h3>Nurul Ain Amira Binti Zulkifli</h3>
                <p class="about-role-sub">IT Student &bull; Web, Mobile, Desktop &amp; Multimedia</p>
                <p>
                    Hello! My name is <strong>Nurul Ain Amira Binti Zulkifli</strong>, an IT student at <strong>Universiti Teknikal Malaysia Melaka (UTeM)</strong> and a Diploma in Information Technology graduate from <strong>Politeknik Mersing Johor</strong>, experienced in web, mobile, and desktop development as well as multimedia editing. I am passionate about software development, problem-solving, and continuously learning new technologies.
                </p>
                <p class="about-bio-last">
                    I enjoy turning ideas into practical solutions and challenging myself to improve both my technical and personal skills. My goal is to grow as a versatile developer and creative contributor who can deliver meaningful and impactful software and digital projects.
                </p>
            </div>
        </div>

        <!-- Quick Information Grid -->
        <div class="about-quick-info-block">
            <h3 class="about-section-subhead">Quick Information</h3>
            <div class="quick-info-grid">
                <div class="quick-info-item">
                    <span class="quick-info-label">Full Name</span>
                    <strong class="quick-info-value">Nurul Ain Amira Binti Zulkifli</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Background</span>
                    <strong class="quick-info-value">Diploma in IT &bull; Degree Student</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Focus Areas</span>
                    <strong class="quick-info-value">Web, Mobile, Desktop &amp; Multimedia</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Work Style</span>
                    <strong class="quick-info-value">Adaptable, Analytical &amp; Collaborative</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Languages</span>
                    <strong class="quick-info-value">Malay, English</strong>
                </div>

                <div class="quick-info-item">
                    <span class="quick-info-label">Goal</span>
                    <strong class="quick-info-value">Practical Software &amp; Creative Solutions</strong>
                </div>
            </div>
        </div>

        <!-- Personal Qualities Block -->
        <div class="about-qualities-block">
            <h3 class="about-section-subhead">Personal Qualities</h3>
            <div class="qualities-grid">
                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Analytical Problem-Solving</h4>
                        <span class="quality-badge">Mindset</span>
                    </div>
                    <p class="quality-desc">
                        Breaks complex system bugs and workflow requirements into structured, practical steps to build reliable solutions.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Adaptability &amp; Fast Learning</h4>
                        <span class="quality-badge">Growth</span>
                    </div>
                    <p class="quality-desc">
                        Quickly picks up new frameworks, tools, and environments across web, mobile, desktop, and creative media.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Team Collaboration</h4>
                        <span class="quality-badge">Teamwork</span>
                    </div>
                    <p class="quality-desc">
                        Communicates clearly with teammates, shares code and design assets smoothly, and stays aligned on project goals.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Attention to Detail</h4>
                        <span class="quality-badge">Craft</span>
                    </div>
                    <p class="quality-desc">
                        Cares about clean UI alignment, responsive layouts, accurate database logic, and polished visual presentation.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Self-Discipline &amp; Reliability</h4>
                        <span class="quality-badge">Accountability</span>
                    </div>
                    <p class="quality-desc">
                        Takes ownership of tasks from planning to testing and delivery, staying consistent under deadlines.
                    </p>
                </article>

                <article class="quality-card">
                    <div class="quality-top">
                        <h4 class="quality-title">Creative &amp; User-Focused</h4>
                        <span class="quality-badge">UX &amp; Media</span>
                    </div>
                    <p class="quality-desc">
                        Combines technical functionality with visual clarity so applications and media feel intuitive and engaging.
                    </p>
                </article>
            </div>
        </div>

        <!-- Moving Skill Images + Full Skill List & Percentage Breakdown -->
        <div class="skill-marquee-block">
            <div class="skill-marquee-head">
                <div>
                    <div class="section-label" style="margin-bottom: 4px;">// SKILL VISUAL SHOWCASE</div>
                    <h3 class="skill-marquee-title">Tools, Languages &amp; Creative Stack</h3>
                </div>

                <div class="skill-controls-row">
                    <div class="skill-filter-bar" role="tablist" aria-label="Filter skill showcase">
                        <button type="button" class="skill-filter-btn is-active" data-filter="all">All (19)</button>
                        <button type="button" class="skill-filter-btn" data-filter="web">Web</button>
                        <button type="button" class="skill-filter-btn" data-filter="app">Mobile &amp; Desktop</button>
                        <button type="button" class="skill-filter-btn" data-filter="tools">DB &amp; Dev Tools</button>
                        <button type="button" class="skill-filter-btn" data-filter="media">Multimedia</button>
                    </div>

                    <button type="button"
                            class="skill-expand-btn"
                            id="toggleSkillsMatrixBtn"
                            aria-expanded="false"
                            aria-controls="skillsMatrixPanel">
                        <span class="expand-label">Show All Skills &amp; %</span>
                        <span class="expand-icon" aria-hidden="true">+</span>
                    </button>
                </div>
            </div>

            <div class="marquee-wrapper">
                <button type="button" class="marquee-arrow marquee-arrow-left" aria-label="Scroll skills left">
                    &#8249;
                </button>

                <div class="marquee-viewport" aria-label="Continuously scrolling skill images from right to left">
                    <div class="marquee-track">
                        {{-- Set 1 --}}
                        <div class="marquee-group">
                            <article class="skill-tile" data-category="app" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/java.jpg') }}" alt="Java"></div>
                                <span class="skill-name">Java</span>
                                <span class="skill-cat">Desktop &amp; OOP</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="92">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/canva.jpg') }}" alt="Canva"></div>
                                <span class="skill-name">Canva</span>
                                <span class="skill-cat">Visual Design</span>
                                <span class="skill-percent-pill">92%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/c.jpg') }}" alt="C#"></div>
                                <span class="skill-name">C#</span>
                                <span class="skill-cat">Desktop &amp; Apps</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="90">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/html5.jpg') }}" alt="HTML"></div>
                                <span class="skill-name">HTML</span>
                                <span class="skill-cat">Web Markup</span>
                                <span class="skill-percent-pill">90%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/css3.jpg') }}" alt="CSS"></div>
                                <span class="skill-name">CSS</span>
                                <span class="skill-cat">UI &amp; Motion</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/bootstrap.jpg') }}" alt="Bootstrap"></div>
                                <span class="skill-name">Bootstrap</span>
                                <span class="skill-cat">Responsive UI</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/ps.png') }}" alt="Adobe Photoshop"></div>
                                <span class="skill-name">Adobe Photoshop</span>
                                <span class="skill-cat">Image Editing</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/pr.png') }}" alt="Adobe Premiere Pro"></div>
                                <span class="skill-name">Adobe Premiere Pro</span>
                                <span class="skill-cat">Video Editing</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/vs.png') }}" alt="Microsoft Visual Studio"></div>
                                <span class="skill-name">Microsoft Visual Studio</span>
                                <span class="skill-cat">IDE</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/mysql.png') }}" alt="MySQL"></div>
                                <span class="skill-name">MySQL</span>
                                <span class="skill-cat">Database</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/Android.png') }}" alt="Android Studio"></div>
                                <span class="skill-name">Android Studio</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/php.png') }}" alt="PHP"></div>
                                <span class="skill-name">PHP</span>
                                <span class="skill-cat">Back-End Web</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/js.png') }}" alt="JavaScript"></div>
                                <span class="skill-name">JavaScript</span>
                                <span class="skill-cat">Interactive Web</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="76">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/flutter.png') }}" alt="Flutter"></div>
                                <span class="skill-name">Flutter</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">76%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laravel.png') }}" alt="Laravel Framework"></div>
                                <span class="skill-name">Laravel Framework</span>
                                <span class="skill-cat">Web Framework</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laragon.png') }}" alt="Laragon"></div>
                                <span class="skill-name">Laragon</span>
                                <span class="skill-cat">Local Server</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="87">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/figma.png') }}" alt="Figma"></div>
                                <span class="skill-name">Figma</span>
                                <span class="skill-cat">UI/UX Design</span>
                                <span class="skill-percent-pill">87%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/git.png') }}" alt="Git"></div>
                                <span class="skill-name">Git</span>
                                <span class="skill-cat">Version Control</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/github.png') }}" alt="GitHub"></div>
                                <span class="skill-name">GitHub</span>
                                <span class="skill-cat">Code Hosting</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>
                        </div>

                        {{-- Set 2 (Exact duplicate of Set 1 for seamless infinite loop) --}}
                        <div class="marquee-group" aria-hidden="true">
                            <article class="skill-tile" data-category="app" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/java.jpg') }}" alt=""></div>
                                <span class="skill-name">Java</span>
                                <span class="skill-cat">Desktop &amp; OOP</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="92">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/canva.jpg') }}" alt=""></div>
                                <span class="skill-name">Canva</span>
                                <span class="skill-cat">Visual Design</span>
                                <span class="skill-percent-pill">92%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/c.jpg') }}" alt=""></div>
                                <span class="skill-name">C#</span>
                                <span class="skill-cat">Desktop &amp; Apps</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="90">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/html5.jpg') }}" alt=""></div>
                                <span class="skill-name">HTML</span>
                                <span class="skill-cat">Web Markup</span>
                                <span class="skill-percent-pill">90%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/css3.jpg') }}" alt=""></div>
                                <span class="skill-name">CSS</span>
                                <span class="skill-cat">UI &amp; Motion</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/bootstrap.jpg') }}" alt=""></div>
                                <span class="skill-name">Bootstrap</span>
                                <span class="skill-cat">Responsive UI</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/ps.png') }}" alt=""></div>
                                <span class="skill-name">Adobe Photoshop</span>
                                <span class="skill-cat">Image Editing</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="80">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/pr.png') }}" alt=""></div>
                                <span class="skill-name">Adobe Premiere Pro</span>
                                <span class="skill-cat">Video Editing</span>
                                <span class="skill-percent-pill">80%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/vs.png') }}" alt=""></div>
                                <span class="skill-name">Microsoft Visual Studio</span>
                                <span class="skill-cat">IDE</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="86">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/mysql.png') }}" alt=""></div>
                                <span class="skill-name">MySQL</span>
                                <span class="skill-cat">Database</span>
                                <span class="skill-percent-pill">86%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="78">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/Android.png') }}" alt=""></div>
                                <span class="skill-name">Android Studio</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">78%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="85">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/php.png') }}" alt=""></div>
                                <span class="skill-name">PHP</span>
                                <span class="skill-cat">Back-End Web</span>
                                <span class="skill-percent-pill">85%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/js.png') }}" alt=""></div>
                                <span class="skill-name">JavaScript</span>
                                <span class="skill-cat">Interactive Web</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="app" data-percent="76">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/flutter.png') }}" alt=""></div>
                                <span class="skill-name">Flutter</span>
                                <span class="skill-cat">Mobile Dev</span>
                                <span class="skill-percent-pill">76%</span>
                            </article>

                            <article class="skill-tile" data-category="web" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laravel.png') }}" alt=""></div>
                                <span class="skill-name">Laravel Framework</span>
                                <span class="skill-cat">Web Framework</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="88">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/laragon.png') }}" alt=""></div>
                                <span class="skill-name">Laragon</span>
                                <span class="skill-cat">Local Server</span>
                                <span class="skill-percent-pill">88%</span>
                            </article>

                            <article class="skill-tile" data-category="media" data-percent="87">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/figma.png') }}" alt=""></div>
                                <span class="skill-name">Figma</span>
                                <span class="skill-cat">UI/UX Design</span>
                                <span class="skill-percent-pill">87%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="82">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/git.png') }}" alt=""></div>
                                <span class="skill-name">Git</span>
                                <span class="skill-cat">Version Control</span>
                                <span class="skill-percent-pill">82%</span>
                            </article>

                            <article class="skill-tile" data-category="tools" data-percent="84">
                                <div class="skill-img-slot"><img src="{{ asset('images/skills/github.png') }}" alt=""></div>
                                <span class="skill-name">GitHub</span>
                                <span class="skill-cat">Code Hosting</span>
                                <span class="skill-percent-pill">84%</span>
                            </article>
                        </div>
                    </div>
                </div>

                <button type="button" class="marquee-arrow marquee-arrow-right" aria-label="Scroll skills right">
                    &#8250;
                </button>
            </div>

            <!-- Expandable Full Skills & Percentage Breakdown -->
            <div id="skillsMatrixPanel" class="skills-matrix-panel" hidden>
                <div class="skills-matrix-header">
                    <h4 class="skills-matrix-title">Complete Skill Breakdown &amp; Proficiency</h4>
                    <span class="skills-matrix-meta" id="skillsMatrixMeta">Showing 19 of 19 skills</span>
                </div>

                <div class="skills-matrix-grid" id="skillsMatrixGrid">
                    {{-- Populated automatically from Set 1 tiles so percentages & logos stay in sync --}}
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- =====================================
     EDUCATION SECTION (#education)
===================================== -->
        <section id="education" class="education-section" aria-labelledby="education-heading">
            <div class="container">
                <div class="education-header">
                    <h2 id="education-heading" class="education-main-title">Academic History</h2>
                    <p class="education-subtitle">
                        A summary of my education journey from secondary school to higher education.
                    </p>
                    <p class="education-note">
                        Click <strong>View Details</strong> on any institution to explore academic awards, certificates, and involvements.
                    </p>
                </div>

                <div class="education-grid">
                    <!-- Current / Degree Card (UTeM) -->
                    <!-- Current / Degree Card (UTeM) -->
                    <article class="edu-card edu-reveal" style="--edu-delay: 0.06s;">
                        <div class="edu-logo-box">
                            <img src="{{ asset('images/journey/utem.png') }}" alt="Universiti Teknikal Malaysia Melaka Logo">
                        </div>
                        <span class="tag">Degree</span>
                        <h3 class="edu-title">Universiti Teknikal Malaysia Melaka</h3>
                        <p class="edu-program">Bachelor of Computer Science (Software Development) with Honours · Faculty of Information and Communication Technology</p>
                        <p class="edu-period">Current Education</p>
                        <button type="button"
                            class="btn btn-primary edu-details-btn"
                            data-edu-modal="degree"
                            data-title="Universiti Teknikal Malaysia Melaka (UTeM)"
                            data-badge="Bachelor of Computer Science (Software Development) with Honours · Faculty of Information and Communication Technology"
                            data-summary="Current Education | Faculty of Information and Communication Technology (FTMK)"
                            data-achievement="Dean's List Award (Dean's Award) · Excellent Academic Achievement"
                            data-details="Pursuing a Bachelor of Computer Science (Software Development) with Honours at FTMK, UTeM building core software engineering skills, collaborating on team systems, and applying practical computing methods."
                            data-certs='[
                {
                    "label": "Dean\u0027s List Award — Bachelor of Computer Science (Software Development) with Honours",
                    "type": "pdf",
                    "src": "{{ asset('certificates/dekan%20utem.pdf') }}"
                }
            ]'
                            data-involvement='[]'>
                            View Details
                        </button>
                    </article>

                    <!-- Diploma: Politeknik Mersing Johor (PMJ) -->
                    <article class="edu-card edu-reveal" style="--edu-delay: 0.14s;">
                        <div class="edu-logo-box">
                            <img src="{{ asset('images/journey/poli.png') }}" alt="Politeknik Mersing Johor Logo">
                        </div>
                        <span class="tag">Diploma</span>
                        <h3 class="edu-title">Politeknik Mersing Johor</h3>
                        <p class="edu-program">Diploma in Information Technology (Digital Technology) · Software &amp; Application Development Track</p>
                        <p class="edu-period">2022 – 2025 · HPNM 3.68</p>
                        <button type="button"
                            class="btn btn-primary edu-details-btn"
                            data-edu-modal="diploma"
                            data-title="Politeknik Mersing Johor (PMJ)"
                            data-badge="Diploma in Information Technology (Digital Technology) · Software &amp; Application Development Track"
                            data-summary="2022 – 2025 | Current HPNM: 3.68"
                            data-achievement="HPNM 3.68 · Dean's List (Sem 2, Sem 3, Sem 4) · Outstanding Student Award (Anugerah Pelajar) · Pelajar Cemerlang · Ketua Jabatan"
                            data-details="Developed the front-end for HR-PriMS (Human Resources Prison Management System) for Jabatan Penjara Malaysia. Created UI/UX mockups and process flowcharts, streamlined data entry, validation, and retrieval, and improved everyday HR workflows."
                            data-certs='[
            {"label": "PIEx — Best Booth (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20BEST%20BOOTH%20PIEX.pdf') }}"},
            {"label": "PIEx — Best Project (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20BEST%20PROJECT%20PIEX.pdf') }}"},
            {"label": "PIEx — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20PIEX.pdf') }}"},
            {"label": "PIEx — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20PIEX.pdf') }}"},
            {"label": "iRISE — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20AWARD%20IRISE.pdf') }}"},
            {"label": "iRISE — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20IRISE.pdf') }}"},
            {"label": "ICIIC — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20AWARD%20ICIIC.pdf') }}"},
            {"label": "ICIIC — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20ICIIC.pdf') }}"},
            {"label": "VIC 2025 — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20VIC%202025.pdf') }}"},
            {"label": "VIC 2025 — Participant Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20PESERTA%20VIC%202025.pdf') }}"},
            {"label": "iDRIVE — Gold Award (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GOLD%20iDRIVE.pdf') }}"},
            {"label": "NCIS — 2nd Runner-Up (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/2ND%20RUNNER%20NCIS.pdf') }}"},
            {"label": "CHIEF\u002724 — Bronze Award / Gangsa (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20CHIEF%2024%20GANGSA.pdf') }}"},
            {"label": "Green Next — HR Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GREEN%20NEXT%20HR.pdf') }}"},
            {"label": "Green Next — Certificate (HR-PriMS)", "type": "pdf", "src": "{{ asset('certificates/HR%20GREEN%20NEXT.pdf') }}"},
            {"label": "CIEF 2023 — Best Pitching", "type": "pdf", "src": "{{ asset('certificates/CIEF2023%202.pdf') }}"},
            {"label": "CIEF 2023 — Certificate", "type": "pdf", "src": "{{ asset('certificates/CIEF2023.pdf') }}"},
            {"label": "Anugerah Pelajar Cemerlang (Outstanding Student Award)", "type": "pdf", "src": "{{ asset('certificates/PELAJAR%20CEMERLANG.pdf') }}"},
            {"label": "Anugerah Ketua Jabatan", "type": "pdf", "src": "{{ asset('certificates/KETUA%20JABATAN.pdf') }}"},
            {"label": "Dean\u0027s List — Semester 2 (DEKAN SEM2)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM2.pdf') }}"},
            {"label": "Dean\u0027s List — Semester 3 (DEKAN SEM3)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM3.pdf') }}"},
            {"label": "Dean\u0027s List — Semester 4 (DEKAN SEM4)", "type": "pdf", "src": "{{ asset('certificates/DEKAN%20SEM4.pdf') }}"},
            {"label": "CompTIA Certificate", "type": "pdf", "src": "{{ asset('certificates/CompTIA.pdf') }}"},
            {"label": "CompTIA Certificate 2", "type": "pdf", "src": "{{ asset('certificates/COMPTIA2.pdf') }}"},
            {"label": "CISCO Certificate", "type": "pdf", "src": "{{ asset('certificates/CISCO.pdf') }}"},
            {"label": "Cybersecurity Explorace 2023", "type": "pdf", "src": "{{ asset('certificates/cybersecurity-explorace-2023.pdf') }}"},
            {"label": "AWS Flash", "type": "pdf", "src": "{{ asset('certificates/AWS%20FLASH.pdf') }}"},
            {"label": "MY5G Ericsson Malaysia — Module 02", "type": "pdf", "src": "{{ asset('certificates/MY5G-Ericsson_Malaysia_PP_Module%2002.pdf') }}"},
            {"label": "MY5G Ericsson Malaysia — Module 03", "type": "pdf", "src": "{{ asset('certificates/MY5G-Ericsson_Malaysia_PP_Module%2003.pdf') }}"},
            {"label": "PDTI AI", "type": "pdf", "src": "{{ asset('certificates/PDTI%20AI.pdf') }}"}
        ]'
                            data-involvement='[
            {"label": "Pengarah Program (Program Director)", "type": "pdf", "src": "{{ asset('certificates/PENGARAH%20PROGRAM.pdf') }}"},
            {"label": "Penyelaras PolyCC STEM", "type": "pdf", "src": "{{ asset('certificates/PENYELARASPOLYCCSTEM.pdf') }}"},
            {"label": "AJK Pendaftaran SPEx", "type": "pdf", "src": "{{ asset('certificates/AJK%20PENDAFTARAN%20SPEX.pdf') }}"},
            {"label": "AJK Kem Peningkatan", "type": "pdf", "src": "{{ asset('certificates/AJKKem%20Peningkatan.pdf') }}"},
            {"label": "Sijil Kem Asas Bimbingan", "type": "pdf", "src": "{{ asset('certificates/SIJIL%20KEM%20ASAS%20BIMBINGAN.pdf') }}"},
            {"label": "Graduan Ke-12", "type": "pdf", "src": "{{ asset('certificates/GRADUANKE-12.pdf') }}"},
            {"label": "AJK Majlis Sekalung Budi", "type": "pdf", "src": "{{ asset('certificates/AJK%20MAJLIS%20SEKALUNG%20BUDI.pdf') }}"},
            {"label": "Penyertaan Majlis Sekalung Budi", "type": "pdf", "src": "{{ asset('certificates/PENYERTAAN%20MAJLIS%20SEKALUNG.pdf') }}"},
            {"label": "Ahli Brute Force", "type": "pdf", "src": "{{ asset('certificates/AHLI%20BRUTE%20FORCE.pdf') }}"},
            {"label": "Ahli PRS (Peer Mentor Club)", "type": "pdf", "src": "{{ asset('certificates/AHLI%20PRS.pdf') }}"},
            {"label": "Pencegahan Gangguan Seksual", "type": "pdf", "src": "{{ asset('certificates/PENCEGAHAN%20GANGGUAN%20SEKSUAL.pdf') }}"},
            {"label": "Mental Rehatkan Diri", "type": "pdf", "src": "{{ asset('certificates/MENTAL%20REHATKAN%20DIRI.pdf') }}"},
            {"label": "Together We Learn", "type": "pdf", "src": "{{ asset('certificates/TOGETHER%20WE%20LEARN.pdf') }}"},
            {"label": "Kendarat", "type": "pdf", "src": "{{ asset('certificates/KENDARAT.pdf') }}"},
            {"label": "Sijil Sukarelawan Kendarat", "type": "pdf", "src": "{{ asset('certificates/SIJIL%20SUKARELAWAN%20KENDARAT.pdf') }}"}
        ]'
                            data-page-url="{{ url('/journey/politeknik-mersing-diploma') }}">
                            View Details
                        </button>
                    </article>

                    <!-- Modal Structure (if not already in your layout) -->
                    <div id="eduModal" class="edu-modal" hidden role="dialog" aria-modal="true" aria-labelledby="eduModalTitle">
                        <div class="edu-modal-backdrop" data-close-edu-modal></div>
                        <div class="edu-modal-dialog">
                            <div class="edu-modal-header">
                                <div>
                                    <h3 id="eduModalTitle" class="edu-modal-title"></h3>
                                    <p id="eduModalBadge" class="edu-modal-badge"></p>
                                </div>
                                <button type="button" class="edu-modal-close" data-close-edu-modal aria-label="Close modal">&times;</button>
                            </div>

                            <p id="eduModalSummary" class="edu-modal-summary"></p>

                            <div class="edu-modal-highlight">
                                <div class="edu-modal-highlight-label">Academic Achievement</div>
                                <div id="eduModalAchievement" class="edu-modal-highlight-value"></div>
                            </div>

                            <div class="edu-modal-block">
                                <h4>Details</h4>
                                <p id="eduModalDetails"></p>
                            </div>

                            <div class="edu-dropdown-group">
                                <button type="button" id="eduCertToggle" class="edu-cert-toggle" aria-expanded="true" aria-controls="eduCertPanel">
                                    <span class="edu-toggle-left">
                                        <span class="edu-toggle-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="8" r="6"></circle>
                                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                            </svg>
                                        </span>
                                        <span>Achievement</span>
                                        <span id="eduCertCount" class="edu-toggle-count"></span>
                                    </span>
                                    <span id="eduCertChevron" class="edu-toggle-chevron">&#9662;</span>
                                </button>
                                <div id="eduCertPanel" class="edu-cert-panel"></div>

                                <button type="button" id="eduInvolvementToggle" class="edu-cert-toggle" aria-expanded="false" aria-controls="eduInvolvementPanel">
                                    <span class="edu-toggle-left">
                                        <span class="edu-toggle-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                        </span>
                                        <span>Involve</span>
                                        <span id="eduInvolvementCount" class="edu-toggle-count"></span>
                                    </span>
                                    <span id="eduInvolvementChevron" class="edu-toggle-chevron">&#9662;</span>
                                </button>
                                <div id="eduInvolvementPanel" class="edu-cert-panel is-collapsed"></div>
                            </div>
                        </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const modal = document.getElementById('eduModal');
                            if (!modal) return;

                            const dialog = modal.querySelector('.edu-modal-dialog');
                            const titleEl = document.getElementById('eduModalTitle');
                            const badgeEl = document.getElementById('eduModalBadge');
                            const summaryEl = document.getElementById('eduModalSummary');
                            const achievementEl = document.getElementById('eduModalAchievement');
                            const detailsEl = document.getElementById('eduModalDetails');
                            const certsPanel = document.getElementById('eduCertPanel');
                            const involvementPanel = document.getElementById('eduInvolvementPanel');
                            const certCountEl = document.getElementById('eduCertCount');
                            const involvementCountEl = document.getElementById('eduInvolvementCount');
                            const pageLinkEl = document.getElementById('eduModalPageLink');

                            const certToggle = document.getElementById('eduCertToggle');
                            const involvementToggle = document.getElementById('eduInvolvementToggle');

                            let lastFocused = null;

                            const ICONS = {
                                achievement: `
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="8" r="6"></circle>
                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
            </svg>`,
                                involve: `
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>`
                            };

                            function applyToggleIcons() {
                                if (certToggle) {
                                    const iconBox = certToggle.querySelector('.edu-toggle-icon');
                                    if (iconBox && !iconBox.querySelector('svg')) {
                                        iconBox.innerHTML = ICONS.achievement;
                                    }
                                }
                                if (involvementToggle) {
                                    const iconBox = involvementToggle.querySelector('.edu-toggle-icon');
                                    if (iconBox && !iconBox.querySelector('svg')) {
                                        iconBox.innerHTML = ICONS.involve;
                                    }
                                }
                            }

                            function decodeHtml(value) {
                                const helper = document.createElement('textarea');
                                helper.innerHTML = String(value || '');
                                return helper.value;
                            }

                            function parseItems(raw) {
                                if (!raw) return [];
                                try {
                                    const parsed = JSON.parse(decodeHtml(raw.trim()));
                                    return Array.isArray(parsed) ? parsed : [];
                                } catch (err) {
                                    return [];
                                }
                            }

                            function getType(item, src) {
                                const explicit = item && typeof item === 'object' && item.type ?
                                    String(item.type).toLowerCase() :
                                    '';
                                if (explicit === 'pdf' || explicit === 'heic' || explicit === 'image') {
                                    return explicit;
                                }
                                const cleanSrc = src.toLowerCase().split('?')[0];
                                if (cleanSrc.endsWith('.pdf')) return 'pdf';
                                if (cleanSrc.endsWith('.heic')) return 'heic';
                                return 'image';
                            }

                            function getBadgeText(type) {
                                if (type === 'pdf') return 'PDF';
                                if (type === 'heic') return 'HEIC';
                                return 'IMG';
                            }

                            function setAccordion(toggleBtn, panelEl, open) {
                                if (!toggleBtn || !panelEl) return;
                                toggleBtn.setAttribute('aria-expanded', String(open));
                                panelEl.classList.toggle('is-collapsed', !open);
                            }

                            function bindAccordion(toggleBtn, panelEl) {
                                if (!toggleBtn || !panelEl) return;
                                toggleBtn.addEventListener('click', function() {
                                    const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
                                    setAccordion(toggleBtn, panelEl, !isOpen);
                                });
                            }

                            function createRow(item) {
                                const isObj = typeof item === 'object' && item !== null;
                                const label = decodeHtml(isObj ? item.label : item);
                                const src = isObj && item.src ? String(item.src).trim() : '';
                                const type = getType(item, src);

                                const row = document.createElement('div');
                                row.className = 'edu-cert-row';

                                if (!src) {
                                    const staticItem = document.createElement('div');
                                    staticItem.className = 'edu-cert-item';
                                    staticItem.textContent = label;
                                    return staticItem;
                                }

                                const link = document.createElement('a');
                                link.href = src;
                                link.target = '_blank';
                                link.rel = 'noopener noreferrer';
                                link.className = 'edu-cert-link';

                                const main = document.createElement('div');
                                main.className = 'edu-cert-main';

                                const badge = document.createElement('span');
                                badge.className = 'edu-cert-badge';
                                badge.textContent = getBadgeText(type);

                                const text = document.createElement('span');
                                text.className = 'edu-cert-title';
                                text.textContent = label;

                                const arrow = document.createElement('span');
                                arrow.className = 'edu-cert-status';
                                arrow.setAttribute('aria-hidden', 'true');
                                arrow.textContent = '↗';

                                main.appendChild(badge);
                                main.appendChild(text);
                                link.appendChild(main);
                                link.appendChild(arrow);
                                row.appendChild(link);

                                return row;
                            }

                            function renderList(panelEl, countEl, items) {
                                if (!panelEl) return;
                                if (countEl) countEl.textContent = items.length + (items.length === 1 ? ' item' : ' items');

                                let inner = panelEl.querySelector('.edu-cert-panel-inner');
                                if (!inner) {
                                    panelEl.innerHTML = '';
                                    inner = document.createElement('div');
                                    inner.className = 'edu-cert-panel-inner';
                                    panelEl.appendChild(inner);
                                }
                                inner.innerHTML = '';

                                if (!items.length) {
                                    const empty = document.createElement('div');
                                    empty.className = 'edu-cert-item';
                                    empty.textContent = 'No records listed.';
                                    inner.appendChild(empty);
                                    return;
                                }

                                const frag = document.createDocumentFragment();
                                items.forEach(function(item) {
                                    frag.appendChild(createRow(item));
                                });
                                inner.appendChild(frag);
                            }

                            function openModal(btn) {
                                lastFocused = btn;

                                if (titleEl) titleEl.textContent = btn.dataset.title || '';
                                if (badgeEl) badgeEl.textContent = btn.dataset.badge || '';
                                if (summaryEl) summaryEl.textContent = btn.dataset.summary || '';
                                if (achievementEl) achievementEl.textContent = btn.dataset.achievement || '';
                                if (detailsEl) detailsEl.textContent = btn.dataset.details || '';

                                const certs = parseItems(btn.dataset.certs);
                                const involvement = parseItems(btn.dataset.involvement);

                                renderList(certsPanel, certCountEl, certs);
                                renderList(involvementPanel, involvementCountEl, involvement);

                                setAccordion(certToggle, certsPanel, true);
                                setAccordion(involvementToggle, involvementPanel, false);

                                if (pageLinkEl) {
                                    if (btn.dataset.pageUrl) {
                                        pageLinkEl.href = btn.dataset.pageUrl;
                                        pageLinkEl.hidden = false;
                                    } else {
                                        pageLinkEl.hidden = true;
                                    }
                                }

                                modal.hidden = false;
                                if (dialog) dialog.scrollTop = 0;
                                document.body.style.overflow = 'hidden';
                            }

                            function closeModal() {
                                modal.hidden = true;
                                document.body.style.overflow = '';
                                if (lastFocused) lastFocused.focus();
                            }

                            applyToggleIcons();

                            document.querySelectorAll('.edu-details-btn').forEach(function(btn) {
                                btn.addEventListener('click', function() {
                                    openModal(btn);
                                });
                            });

                            modal.querySelectorAll('[data-close-edu-modal]').forEach(function(el) {
                                el.addEventListener('click', closeModal);
                            });

                            document.addEventListener('keydown', function(e) {
                                if (e.key === 'Escape' && !modal.hidden) closeModal();
                            });

                            bindAccordion(certToggle, certsPanel);
                            bindAccordion(involvementToggle, involvementPanel);
                        });
                    </script>

                    <!-- Secondary: SMK Sultan Abdul Samad -->
                    <article class="edu-card edu-reveal" style="--edu-delay: 0.22s;">
                        <div class="edu-logo-box">
                            <img src="{{ asset('images/journey/smksas.png') }}" alt="SMK Sultan Abdul Samad Logo">
                        </div>
                        <span class="tag">Secondary School</span>
                        <h3 class="edu-title">SMK Sultan Abdul Samad</h3>
                        <p class="edu-program">Sijil Pelajaran Malaysia (SPM) Secondary School · Business and Arts Stream </p>
                        <p class="edu-period">2018 – 2022</p>
                        <button type="button"
                            class="btn btn-primary edu-details-btn"
                            data-edu-modal="secondary"
                            data-title="SMK Sultan Abdul Samad, Klang"
                            data-badge="Sijil Pelajaran Malaysia (SPM) · Secondary School (2018 – 2022)"
                            data-summary="Completed secondary education at SMK Sultan Abdul Samad, Klang (SPM 2021), building foundational discipline, teamwork, and co-curricular involvement."
                            data-achievement="Anugerah Super Aktif VIP 2021 · Anugerah Gangsa Suasa · SPM (2021)"
                            data-details="Developed core study habits, leadership, and team collaboration skills across uniform body camps, fitness events, religious programs, and online competitions."
                            data-certs='[
                {"label": "Anugerah Super Aktif VIP 2021 — Secondary Co-Curricular Award", "type": "pdf", "src": "{{ asset('certificates/S%20ANUGERAH%20SUPER%20AKTIF%20VIP%202021.pdf') }}"},
                {"label": "Anugerah Gangsa Suasa — Secondary Award Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20ANUGERAH%20GANGSA%20SUASA.pdf') }}"},
                {"label": "Ke-4 Virtual Run 2021 — Secondary Participation Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KE-4%20VITUAL%20RUN%202021.pdf') }}"},
                {"label": "Kem PBSM Daerah — District Level Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20PBSM%20DAERAH.pdf') }}"},
                {"label": "Kem PBSM — Persatuan Bulan Sabit Merah Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20PBSM.pdf') }}"},
                {"label": "Kem Remaja Wawasan 2017 — Youth Camp Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20KEM%20REMAJA%20WAWASAN%202017.pdf') }}"},
                {"label": "Pentadarus Bulan Ramadhan — School Program Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20PENTADARUS%20BULAN%20RAMADHAN.pdf') }}"},
                {"label": "Penyertaan Pertandingan (Online) — Online Competition Certificate", "type": "pdf", "src": "{{ asset('certificates/S%20PENYERTAAN%20PERTANDINGAN%20%28ONLINE%29.pdf') }}"}
            ]'
                            data-page-url="{{ url('/journey/smk-sultan-abdul-samad') }}">
                            View Details
                        </button>
                    </article>
                </div>
            </div>

            <!-- Education Details Modal -->
            <div id="eduModal" class="edu-modal" role="dialog" aria-modal="true" aria-labelledby="eduModalTitle" hidden>
                <div class="edu-modal-backdrop" data-close-edu-modal></div>
                <div class="edu-modal-dialog">
                    <button type="button" class="edu-modal-close" aria-label="Close modal" data-close-edu-modal>&times;</button>
                    <h3 id="eduModalTitle" class="edu-modal-title"></h3>
                    <p id="eduModalBadge" class="edu-modal-badge"></p>
                    <p id="eduModalSummary" class="edu-modal-summary"></p>

                    <div class="edu-modal-highlight">
                        <div class="edu-modal-highlight-label">Academic Achievement</div>
                        <div id="eduModalAchievement" class="edu-modal-highlight-value"></div>
                    </div>

                    <div class="edu-modal-block">
                        <h4>Details</h4>
                        <p id="eduModalDetails"></p>
                    </div>

                    <div class="edu-modal-dropdown">
                        <button type="button" class="edu-cert-toggle" id="eduCertToggle" aria-expanded="true">
                            <span>&#127942; Certificates &amp; Achievements</span>
                            <span class="edu-cert-chevron" id="eduCertChevron">&#9652;</span>
                        </button>
                        <div class="edu-cert-panel" id="eduCertPanel">
                            <div class="edu-cert-item" id="eduModalCerts"></div>
                        </div>
                    </div>

                    <div class="edu-modal-footer">
                        <a id="eduModalPageLink" href="#" class="edu-modal-page-link" hidden>Open Dedicated Page &rarr;</a>
                    </div>
                </div>
            </div>
        </section>
<!-- Auto-Moving Achievement Gallery at End of Academic History -->
               <div class="edu-gallery-block edu-gallery-block--flush" aria-label="Achievement photo gallery">
    <div class="edu-gallery-head">
        <div>
            <div class="section-label">// JOURNEY GALLERY</div>
            <h3 class="edu-gallery-title">Moments &amp; Highlights</h3>
        </div>
        <p class="edu-gallery-sub">Hover to pause • Use arrows to step</p>
    </div>

    <div class="edu-gallery-wrapper">
        <button type="button" class="edu-gallery-arrow edu-gallery-prev" aria-label="Scroll photos left">&#8249;</button>

        <div class="edu-gallery-viewport">
            <div class="edu-gallery-track edu-gallery-track--fast">
                @php
                    $memoryFiles = [];
                    for ($i = 1; $i <= 37; $i++) {
                        $filename = $i === 1 ? "{$i}.jpg" : "{$i}.jpeg";
                        $memoryFiles[] = [
                            'src' => asset("images/memories/{$filename}"),
                            'alt' => "Memory {$i}",
                        ];
                    }
                @endphp

                <!-- Group 1 -->
                <div class="edu-gallery-group">
                    @foreach ($memoryFiles as $file)
                        <figure class="edu-photo-card edu-photo-card--clean">
                            <div class="edu-photo-frame">
                                <img src="{{ $file['src'] }}" alt="{{ $file['alt'] }}" loading="lazy">
                            </div>
                        </figure>
                    @endforeach
                </div>

                <!-- Group 2 (Duplicate for seamless infinite loop) -->
                <div class="edu-gallery-group" aria-hidden="true">
                    @foreach ($memoryFiles as $file)
                        <figure class="edu-photo-card edu-photo-card--clean">
                            <div class="edu-photo-frame">
                                <img src="{{ $file['src'] }}" alt="" loading="lazy">
                            </div>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>

        <button type="button" class="edu-gallery-arrow edu-gallery-next" aria-label="Scroll photos right">&#8250;</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const track = document.querySelector('.edu-gallery-track');
    const prevBtn = document.querySelector('.edu-gallery-prev');
    const nextBtn = document.querySelector('.edu-gallery-next');
    if (!track) return;

    let offset = 0;

    function nudge(delta) {
        offset += delta;
        track.style.setProperty('--edu-manual-offset', `${offset}px`);
    }

    prevBtn?.addEventListener('click', () => nudge(266));
    nextBtn?.addEventListener('click', () => nudge(-266));
});
</script>
        <!-- experience  -->
        <section id="experience">
            <div class="container">

                <div class="section-label">// JOURNEY &amp; EXPERIENCE</div>
                <h2 class="section-title">
                    Education, Internship &amp; Part-Time Experience
                </h2>

                <div class="timeline">

                    <!-- Secondary Education -->
                    <div class="timeline-item">
                        <div class="timeline-year">2018 – 2021</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/smksas.png') }}" alt="SMK Sultan Abdul Samad Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Education · Secondary (SPM)</span>
                                    <h3>SMK Sultan Abdul Samad</h3>
                                    <div class="role-line">Sijil Pelajaran Malaysia · Business and Arts Stream</div>
                                </div>
                            </div>
                            <p>
                                Completed secondary education in Klang, building foundational discipline, teamwork, and co-curricular leadership.
                            </p>
                            <ul class="detail-list">
                                <li>Served as a school prefect (Pengawas Sekolah) while balancing academic coursework.</li>
                                <li>Participated actively in uniform body camps, sports events, and school programs.</li>
                            </ul>
                        </div>
                    </div>


                    <!-- Part-Time Before Diploma: NIH -->
                    <div class="timeline-item">
                        <div class="timeline-year"> 2022</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/NIH.png') }}" alt="National Institute Malaysia Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Part-Time · 3 Months · First Job Experience</span>
                                    <h3>National Institute Malaysia</h3>
                                    <div class="role-line">Operative</div>
                                </div>
                            </div>
                            <p>
                                Gained my first part-time working experience supporting daily workplace upkeep and facility readiness with reliability and attention to detail.
                            </p>
                            <ul class="detail-list">
                                <li>Prepared, tidied, and reset meeting rooms before and after scheduled sessions.</li>
                                <li>Maintained cleanliness and hygiene across NIH staff offices to ensure a neat, comfortable working environment.</li>
                            </ul>
                        </div>
                    </div>
                    <!-- Diploma -->
                    <div class="timeline-item">
                        <div class="timeline-year">2022 – 2025</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/poli.png') }}" alt="Politeknik Mersing Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Education · Diploma</span>
                                    <h3>Politeknik Mersing Johor</h3>
                                    <div class="role-line">Diploma in Information Technology · Software &amp; Application Development</div>
                                </div>
                            </div>
                            <p>
                                Graduated with a 3.68 CGPA, pairing software development and UI/UX work with multi-award-winning innovation projects for <strong>Jabatan Penjara Malaysia</strong>, technical certifications, and active student leadership.
                            </p>
                            <ul class="detail-list">
                                <li>Developed front-end interfaces, UI/UX mockups, and flowcharts for <strong>HR-PriMS</strong> (client: <strong>Jabatan Penjara Malaysia</strong>), earning Gold medals across innovation competitions, Best Project/Booth honors, NCIS 2nd Runner-Up, CHIEF'24 Bronze, and CIEF 2023 Best Pitching.</li>
                                <li>Achieved consecutive Dean's List awards (Sem 2–4) and Outstanding Student recognition while completing learning credentials in cybersecurity, networking, 5G, and AI.</li>
                                <li>Stepped into event leadership and team roles—including Program Director, PolyCC STEM coordinator, SPEx and convocation committees, PRS peer mentoring, and Kendarat community volunteering.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Part-Time Diploma Sem Break: McD -->
                    <div class="timeline-item">
                        <div class="timeline-year"> 2022 – 2024</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/mcd.png') }}" alt="McDonald's Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Part-Time · 5 Months · Sem Break</span>
                                    <h3>McDonald's (McD)</h3>
                                    <div class="role-line">Crew — Counter, 3PO, Kiosk &amp; Drive-Thru</div>
                                </div>
                            </div>
                            <p>
                                Worked across front-of-house, self-service, delivery, and drive-thru stations in a fast-paced team environment during semester breaks.
                            </p>
                            <ul class="detail-list">
                                <li><strong>Counter &amp; Kiosk:</strong> Took orders, handled cash/card payments, assisted guests with self-ordering kiosks, and packed orders cleanly.</li>
                                <li><strong>3PO &amp; Drive-Thru:</strong> Prepared and verified third-party delivery orders and served drive-thru customers with speed and accuracy.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Internship -->
                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/zen.png') }}" alt="Zen Computer System Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Internship · Industry Training</span>
                                    <h3>Zen Computer System</h3>
                                    <div class="role-line">Solution Developer Intern</div>
                                </div>
                            </div>
                            <p>
                                Worked as a Solution Developer Intern across projects for the <strong>Malaysian Communications and Multimedia Commission (MCMC)</strong>, <strong>Kementerian Kemajuan Desa dan Wilayah (KKDW)</strong>, and <strong>Jabatan Kebajikan Masyarakat (JKM)</strong>—building dashboards and mobile applications, participating in online and face-to-face client meetings, resolving User Acceptance Testing (UAT) items, and working with Power BI, Laravel, Flutter, GitHub, and GitLab.
                            </p>
                            <ul class="detail-list">
                                <li><strong>Malaysian Communications and Multimedia Commission (MCMC — Pakej MAP):</strong> Contributed to Google Analytics and Power BI dashboards to support tracking and reporting.</li>
                                <li><strong>Kementerian Kemajuan Desa dan Wilayah (KKDW) &amp; Jabatan Kebajikan Masyarakat (JKM — eZi2Care):</strong> Worked on Power BI dashboard interfaces for KKDW and mobile application features for JKM's eZi2Care using Flutter and Laravel.</li>
                                <li><strong>Client Meetings, UAT &amp; Version Control:</strong> Joined online and face-to-face client sessions, resolved UAT issues, and managed code workflows via GitHub and GitLab.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Part-Time Before Degree: J&T Express -->
                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/jnt.png') }}" alt="J&amp;T Express Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Part-Time · 3 Months · Before Degree</span>
                                    <h3>J&amp;T Express</h3>
                                    <div class="role-line">Bagging &amp; Parcel Sorting</div>
                                </div>
                            </div>
                            <p>
                                Sorted, scanned, and bagged parcels quickly and accurately in a fast-paced warehouse team before starting Degree studies.
                            </p>
                        </div>
                    </div>

                    <!-- Current Education: UTeM -->
                    <div class="timeline-item">
                        <div class="timeline-year">2026 · Current</div>
                        <div class="timeline-dot"></div>

                        <div class="timeline-content">
                            <div class="timeline-head">
                                <div class="timeline-logo">
                                    <img src="{{ asset('images/journey/utem.png') }}" alt="UTeM Logo">
                                </div>
                                <div class="timeline-head-text">
                                    <span class="tag">Education · Degree · Current</span>
                                    <h3>Universiti Teknikal Malaysia Melaka (UTeM)</h3>
                                    <div class="role-line">Bachelor's Degree Student · Information Technology</div>
                                </div>
                            </div>
                            <p>
                                Pursuing a Bachelor's Degree in Information Technology, focusing on software engineering and system development.
                            </p>
                            <ul class="detail-list">
                                <li>Achieved Semester 1 Dean's List recognition.</li>
                                <li>Built a Salon Management System for Workshop 1.</li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>

<section id="projects">
    <div class="container">
        <p class="section-label">// MY PROJECTS</p>
        <h2 class="section-title">Featured Projects</h2>
        <p class="proj-sub">Click any project to view details.</p>

        <div class="proj-grid">
            <button type="button" class="proj-card is-featured" data-modal="modal-hr">
                <div class="proj-thumb">
                    <img src="/HRproject/landing.png" alt="HR-PriMS">
                </div>
                <div class="proj-card-title">HR-PriMS (Human Resources Prison Management System)</div>
            </button>

            <button type="button" class="proj-card" data-modal="modal-salon">
                <div class="proj-thumb">
                    <img src="/HRproject/salon.png" alt="Salon Management System">
                </div>
                <div class="proj-card-title">Salon Management System</div>
            </button>
        </div>
    </div>

    <dialog id="modal-hr" class="proj-dialog">
        <div class="proj-dialog-top">
            <button type="button" class="proj-close" aria-label="Close">&times;</button>
        </div>
        <div class="proj-dialog-grid">
            <div class="proj-media-col">
                <div class="proj-dialog-img">
                    <img src="/HRproject/landing.png" alt="HR-PriMS">
                </div>
                <h3 class="proj-under-title">HR-PriMS (Human Resources Prison Management System)</h3>
            </div>
            <div class="proj-details-col">
                <p class="proj-muted">A human resource management system developed for Jabatan Penjara Malaysia to streamline staff data entry, validation, and retrieval.</p>
                <p class="proj-muted proj-awards-line"><strong>Awards:</strong> Gold at PIEX (Best Project &amp; Best Booth), ICIIC, IRISE, iDRIVE, and VIC 2025; Bronze at CHIEF 24; GREEN NEXT recognition.</p>

                <div class="proj-tech-heading">Technologies Used</div>
                <div class="proj-tech-row">
                    <span class="proj-tech-chip">Laravel</span>
                    <span class="proj-tech-chip">PHP</span>
                    <span class="proj-tech-chip">MySQL</span>
                    <span class="proj-tech-chip">HTML</span>
                    <span class="proj-tech-chip">CSS</span>
                    <span class="proj-tech-chip">JavaScript</span>
                </div>

                <a
                    href="https://youtu.be/fL0TY32xCpo?si=WI0vgQvfWG5IIkjp"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="proj-yt-btn"
                >
                    &#127760; YouTube Demo
                </a>
            </div>
        </div>
    </dialog>

    <dialog id="modal-salon" class="proj-dialog">
        <div class="proj-dialog-top">
            <button type="button" class="proj-close" aria-label="Close">&times;</button>
        </div>
        <div class="proj-dialog-grid">
            <div class="proj-media-col">
                <div class="proj-dialog-img">
                    <img src="/HRproject/salon2.png" alt="Salon Management System">
                </div>
                <h3 class="proj-under-title">Salon Management System</h3>
            </div>
            <div class="proj-details-col">
                <p class="proj-muted">A console-based salon management and revenue analysis system that handles payment recording, booking/transaction tracking (RM), and financial reporting.</p>
                <p class="proj-muted proj-awards-line"><strong>Features:</strong> Lifetime and filtered revenue reporting (by year or month &amp; year), recent transaction status logs, and bank transfer payment recording with transaction ID verification.</p>

                <div class="proj-tech-heading">Technologies Used</div>
                <div class="proj-tech-row">
                    <span class="proj-tech-chip">C++</span>
                    <span class="proj-tech-chip">CLI</span>
                    <span class="proj-tech-chip">Revenue Analytics</span>
                    <span class="proj-tech-chip">Payment Tracking</span>
                    <span class="proj-tech-chip">Reporting</span>
                </div>
            </div>
        </div>
    </dialog>
</section>

<script>
document.querySelectorAll('[data-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var dialog = document.getElementById(btn.dataset.modal);
        if (dialog && typeof dialog.showModal === 'function') {
            dialog.showModal();
        }
    });
});

document.querySelectorAll('.proj-dialog').forEach(function (dialog) {
    var closeBtn = dialog.querySelector('.proj-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            dialog.close();
        });
    }
    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) {
            dialog.close();
        }
    });
});
</script>

       <section id="contact">
  <div class="container">
    <div class="contact-header">
      <div class="section-label">// CONTACT</div>
      <h2 class="section-title">Contact Me</h2>
      <p class="contact-subtitle">
        Feel free to reach out for software development collaborations, front-end/mobile UI work, or internship opportunities.
      </p>
    </div>

    <div class="contact-grid contact-grid--centered">
      <div class="card contact-card contact-card--featured">
        <div class="contact-icon-badge" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
          </svg>
        </div>

        <h3>Direct Channels</h3>

        <div class="contact-item">
          <span class="contact-label">Email</span>
          <div class="contact-value-row">
            <a href="mailto:nurulainamira004@gmail.com" class="contact-link">
              nurulainamira004@gmail.com
            </a>
            <button
              type="button"
              class="copy-btn"
              data-copy="nurulainamira004@gmail.com"
              aria-label="Copy email address"
            >
              Copy
            </button>
          </div>
        </div>

        <div class="contact-item">
          <span class="contact-label">Phone / WhatsApp</span>
          <div class="contact-value-row">
            <a href="tel:+601139988965" class="contact-link">
              +60 11-3998 8965
            </a>
            <button
              type="button"
              class="copy-btn"
              data-copy="+601139988965"
              aria-label="Copy phone number"
            >
              Copy
            </button>
          </div>
        </div>

        <div class="contact-item">
          <span class="contact-label">Location</span>
          <div class="contact-address">
            A-2-3 Pangsapuri Bukit Kuda, off Jalan Perak,<br />
            41300 Klang, Selangor, Malaysia
          </div>
        </div>

        <div class="hero-actions">
          <a
            href="mailto:nurulainamira004@gmail.com?subject=Portfolio%20Inquiry%20-%20Nurul%20Ain%20Amira"
            class="btn btn-primary"
          >
            Email Me <span class="btn-arrow">&rarr;</span>
          </a>
          <a
            href="https://github.com/miemieowww"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-outline"
          >
            GitHub Profile
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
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
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#education">Academic History</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</div>

      <!-- Column 3: Contact -->
      <div class="footer-col footer-contact">
        <h3 class="footer-heading">Contact</h3>
        <div class="contact-row">
          <div class="contact-info">
            <span class="contact-icon">✉</span>
            <span>Email Me</span>
          </div>
          <button type="button" class="copy-btn" onclick="copyText('your-email@example.com', this)">Copy</button>
        </div>

        <div class="contact-row">
          <div class="contact-info">
            <span class="contact-icon">📞</span>
            <span>+60 11-3998 8965</span>
          </div>
          <button type="button" class="copy-btn" onclick="copyText('+60 11-3998 8965', this)">Copy</button>
        </div>

        <div class="contact-row">
          <div class="contact-info">
            <span class="contact-icon">🐱</span>
            <a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a>
          </div>
        </div>
      </div>
    </div>

    <hr class="footer-divider" />

<div class="footer-bottom footer-bottom--split">
  <span class="footer-spacer" aria-hidden="true"></span>
  <p class="copyright">© 2026 Nurul Ain Amira. All Rights Reserved.</p>
  <button type="button" class="back-to-top" onclick="scrollToTop()" aria-label="Back to top">
    <span>Back to top</span>
    <svg class="arrow-up-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M12 19V5"></path>
      <path d="m5 12 7-7 7 7"></path>
    </svg>
  </button>
</div>
</body>

</html>
<script>
    JavaScript
function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}

function copyText(text, buttonEl) {
  navigator.clipboard?.writeText(text);
  const original = buttonEl.textContent;
  buttonEl.textContent = "Copied";
  setTimeout(() => {
    buttonEl.textContent = original;
  }, 1500);
}
</script>

<script>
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
</script>

<script>
    (function() {
        const buttons = document.querySelectorAll('.skill-filter-btn');
        const tiles = document.querySelectorAll('.skill-tile');
        if (!buttons.length || !tiles.length) return;

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-filter');
                buttons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                tiles.forEach((tile) => {
                    const cat = tile.getAttribute('data-category');
                    if (filter === 'all' || cat === filter) {
                        tile.classList.remove('is-dimmed');
                    } else {
                        tile.classList.add('is-dimmed');
                    }
                });
            });
        });
    })();
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const aboutSection = document.getElementById('about');
    if (!aboutSection) return;

    const track = aboutSection.querySelector('.marquee-track');
    const leftBtn = aboutSection.querySelector('.marquee-arrow-left');
    const rightBtn = aboutSection.querySelector('.marquee-arrow-right');
    const filterBtns = aboutSection.querySelectorAll('.skill-filter-btn');
    const allTiles = aboutSection.querySelectorAll('.skill-tile');
    const firstGroupTiles = aboutSection.querySelectorAll('.marquee-group:first-child .skill-tile');

    const toggleBtn = document.getElementById('toggleSkillsMatrixBtn');
    const matrixPanel = document.getElementById('skillsMatrixPanel');
    const matrixGrid = document.getElementById('skillsMatrixGrid');
    const matrixMeta = document.getElementById('skillsMatrixMeta');

    let manualOffset = 0;
    let activeFilter = 'all';

    // Build detailed skill cards from Set 1 so there is a single source of truth
    if (matrixGrid && firstGroupTiles.length) {
        firstGroupTiles.forEach((tile) => {
            const name = tile.querySelector('.skill-name')?.textContent.trim() || '';
            const role = tile.querySelector('.skill-cat')?.textContent.trim() || '';
            const imgSrc = tile.querySelector('.skill-img-slot img')?.getAttribute('src') || '';
            const pct = Number(tile.dataset.percent) || 80;
            const category = tile.dataset.category || 'all';

            const card = document.createElement('div');
            card.className = 'skill-detail-card';
            card.dataset.category = category;
            card.innerHTML = `
                <div class="skill-detail-top">
                    <div class="skill-detail-icon">
                        <img src="${imgSrc}" alt="${name}">
                    </div>
                    <div class="skill-detail-info">
                        <span class="skill-detail-name">${name}</span>
                        <span class="skill-detail-role">${role}</span>
                    </div>
                    <span class="skill-detail-pct">${pct}%</span>
                </div>
                <div class="skill-progress-track" aria-hidden="true">
                    <div class="skill-progress-fill" style="--pct: ${pct}%;"></div>
                </div>
            `;
            matrixGrid.appendChild(card);
        });
    }

    function applyManualOffset(delta) {
        if (!track) return;
        manualOffset += delta;
        track.style.setProperty('--manual-offset', `${manualOffset}px`);
    }

    leftBtn?.addEventListener('click', () => applyManualOffset(220));
    rightBtn?.addEventListener('click', () => applyManualOffset(-220));

    function syncMatrixFilter() {
        const detailCards = matrixGrid?.querySelectorAll('.skill-detail-card') || [];
        let visibleCount = 0;

        detailCards.forEach((card) => {
            const matches = activeFilter === 'all' || card.dataset.category === activeFilter;
            card.classList.toggle('is-hidden', !matches);
            if (matches) visibleCount++;
        });

        if (matrixMeta) {
            matrixMeta.textContent = `Showing ${visibleCount} of ${detailCards.length} skills`;
        }
    }

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeFilter = btn.dataset.filter || 'all';

            filterBtns.forEach((b) => {
                const isSelected = b === btn;
                b.classList.toggle('is-active', isSelected);
                b.setAttribute('aria-selected', String(isSelected));
            });

            allTiles.forEach((tile) => {
                const matches = activeFilter === 'all' || tile.dataset.category === activeFilter;
                tile.classList.toggle('is-dimmed', !matches);
            });

            syncMatrixFilter();
        });
    });

    toggleBtn?.addEventListener('click', () => {
        const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        const nextState = !isExpanded;

        toggleBtn.setAttribute('aria-expanded', String(nextState));
        const labelEl = toggleBtn.querySelector('.expand-label');
        const iconEl = toggleBtn.querySelector('.expand-icon');

        if (labelEl) {
            labelEl.textContent = nextState ? 'Hide Skills & %' : 'Show All Skills & %';
        }
        if (iconEl) {
            iconEl.textContent = nextState ? '−' : '+';
        }

        if (matrixPanel) {
            matrixPanel.hidden = !nextState;
            if (nextState) {
                syncMatrixFilter();
            }
        }
    });
});
</script>
<script>function scrollToTop() {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
}

(function () {
  const btn = document.querySelector(".back-to-top");
  if (!btn) return;

  const updateVisibility = () => {
    btn.classList.toggle("is-visible", window.scrollY > 300);
  };

  window.addEventListener("scroll", updateVisibility, { passive: true });
  updateVisibility();
})();</script>