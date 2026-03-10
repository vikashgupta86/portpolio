<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Vikash Kumar | Portfolio')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f5fb;
            --bg-alt: #ffffff;
            --accent: #2563eb;
            --accent-2: #0f766e;
            --accent-soft: rgba(37,99,235,0.12);
            --text: #111827;
            --text-muted: #6b7280;
            --border-subtle: #e5e7eb;
            --danger: #dc2626;
        }
        * { box-sizing: border-box; }
        html {
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background:
                radial-gradient(circle at 0% 0%, rgba(209,213,219,0.6), transparent 55%),
                linear-gradient(to bottom, #f9fafb, #edf1f8);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 3rem;
        }
        header.site-header {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.94);
            border-bottom: 1px solid rgba(209,213,219,0.8);
            box-shadow: 0 12px 30px rgba(15,23,42,0.06);
        }
        header.site-header .inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .brand-avatar {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: radial-gradient(circle at 20% 0%, #60a5fa, #2563eb 60%, #1d4ed8 100%);
            box-shadow: 0 10px 25px rgba(15,23,42,0.25);
        }
        .brand-text {
            display: flex;
            flex-direction: column;
        }
        .brand-text strong {
            font-size: 0.95rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #111827;
        }
        .brand-text span {
            font-size: 0.75rem;
            color: var(--text-muted);
        }
        nav.site-nav {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            font-size: 0.85rem;
        }
        nav.site-nav a {
            color: var(--text-muted);
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            transition: all 0.16s ease-out;
        }
        nav.site-nav a:hover {
            color: var(--accent);
            background-color: rgba(209,213,219,0.45);
        }
        .btn-pill {
            border-radius: 999px;
            padding: 0.45rem 0.95rem;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(148,163,184,0.7);
            background: linear-gradient(to right, #ffffff, #f3f4f6);
            color: #1f2937;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            cursor: pointer;
            transition: all 0.16s ease-out;
        }
        .btn-pill:hover {
            border-color: var(--accent);
            box-shadow: 0 8px 22px rgba(37,99,235,0.18);
            transform: translateY(-1px);
        }
        main {
            margin-top: 1.25rem;
        }
        .card {
            position: relative;
            border-radius: 1.1rem;
            padding: 1.6rem;
            background: var(--bg-alt);
            border: 1px solid rgba(229,231,235,0.95);
            box-shadow:
                0 16px 40px rgba(15,23,42,0.07),
                0 0 0 1px rgba(243,244,246,0.8);
            overflow: hidden;
            transition: box-shadow 0.16s ease-out, transform 0.16s ease-out;
        }
        .card:hover {
            transform: translateY(-1px);
            box-shadow:
                0 20px 55px rgba(15,23,42,0.09),
                0 0 0 1px rgba(209,213,219,0.9);
        }
        .muted {
            color: var(--text-muted);
        }
        .section-title {
            font-size: 0.8rem;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.55rem;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .section-title::before {
            content: "";
            width: 26px;
            height: 1px;
            border-radius: 999px;
            background: linear-gradient(to right, rgba(37,99,235,0.9), rgba(209,213,219,0));
        }
        .chip {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            font-size: 0.75rem;
            color: var(--text-muted);
            gap: 0.25rem;
        }
        .badge-soft {
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            background: rgba(34,197,94,0.08);
            color: #15803d;
            font-size: 0.7rem;
            border: 1px solid rgba(34,197,94,0.35);
        }
        .glass {
            background: #ffffff;
            border: 1px solid rgba(229,231,235,0.95);
            border-radius: 1rem;
            box-shadow:
                0 10px 30px rgba(15,23,42,0.06),
                0 0 0 1px rgba(243,244,246,0.9);
        }
        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1.1fr);
            gap: 1.75rem;
        }
        @media (max-width: 900px) {
            .grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        @media (max-width: 640px) {
            header.site-header .inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            nav.site-nav {
                width: 100%;
                justify-content: space-between;
            }
            .card {
                padding: 1.25rem;
            }
        }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: rgba(34,197,94,0.07);
            border: 1px solid rgba(34,197,94,0.3);
            color: #15803d;
        }
        .alert-error {
            background: rgba(248,113,113,0.07);
            border: 1px solid rgba(248,113,113,0.6);
            color: #b91c1c;
        }
        .form-control {
            width: 100%;
            padding: 0.55rem 0.75rem;
            border-radius: 0.6rem;
            border: 1px solid var(--border-subtle);
            background: #f9fafb;
            color: var(--text);
            font-size: 0.85rem;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 1px rgba(37,99,235,0.35);
            background: #ffffff;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.6rem 1.1rem;
            border-radius: 0.7rem;
            background: linear-gradient(to right, #2563eb, #1d4ed8);
            color: white;
            border: none;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(37,99,235,0.35);
            transition: transform 0.12s ease-out, box-shadow 0.12s ease-out;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 40px rgba(37,99,235,0.4);
        }
        .btn-ghost {
            padding: 0.45rem 0.9rem;
            border-radius: 0.7rem;
            border: 1px solid rgba(148,163,184,0.7);
            background: #ffffff;
            color: var(--text-muted);
            font-size: 0.8rem;
            cursor: pointer;
        }
        .btn-ghost:hover {
            background: #f3f4f6;
            color: #111827;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8rem;
        }
        th, td {
            padding: 0.55rem 0.55rem;
            text-align: left;
        }
        th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            border-bottom: 1px solid #e5e7eb;
        }
        tr + tr td {
            border-top: 1px solid #e5e7eb;
        }
    </style>
    @stack('head')
</head>
<body>
<header class="site-header">
    <div class="inner">
        <div class="brand">
            <div class="brand-avatar"></div>
            <div class="brand-text">
                <strong>Vikash Kumar</strong>
                <span>Laravel / PHP Developer</span>
            </div>
        </div>
        <nav class="site-nav">
            <a href="{{ route('portfolio.home') }}">Portfolio</a>
            <a href="#experience">Experience</a>
            <a href="#education">Education</a>
            <a href="#skills">Skills</a>
            <a href="#contact">Contact</a>
            <a href="{{ route('admin.login') }}" class="btn-pill">
                <span>Admin</span>
            </a>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        @yield('content')
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

