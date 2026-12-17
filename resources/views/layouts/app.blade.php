<!doctype html>
<html lang="lt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Būtent konsultantas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --red: #d80000; --red-dark: #b00000; --ink: #18181b; --text: #57534e; --muted: #a8a29e; --bg: #f7f5f2; --line: #e7e5e4; }
        * { box-sizing: border-box; }
        body { font-family: Poppins, system-ui, sans-serif; background: var(--bg); margin: 0; color: var(--text); line-height: 1.5; }
        header { background: rgba(247,245,242,.92); border-bottom: 1px solid var(--line); position: sticky; top: 0; backdrop-filter: blur(6px); z-index: 10; }
        .bar { max-width: 960px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .brand { font-weight: 800; font-size: 20px; color: var(--ink); text-decoration: none; letter-spacing: -.5px; }
        .brand span { color: var(--red); }
        nav { display: flex; gap: 4px; }
        nav a { padding: 8px 16px; border-radius: 10px; color: var(--ink); text-decoration: none; font-size: 15px; font-weight: 500; }
        nav a:hover { background: #fff; }
        nav a.active { background: var(--red); color: #fff; }
        main { max-width: 960px; margin: 0 auto; padding: 28px 24px; }
        .card { background: #fff; border-radius: 14px; padding: 24px; border: 1px solid var(--line); box-shadow: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.04); }
        h1 { margin-top: 0; color: var(--ink); font-weight: 700; letter-spacing: -.5px; }
        a { color: var(--red); }
        footer { background: var(--ink); color: var(--muted); text-align: center; font-size: 13px; padding: 28px 24px; margin-top: 32px; }
    </style>
    @stack('styles')
</head>
<body>
<header>
    <div class="bar">
        <a class="brand" href="/">b<span>ū</span>tent konsultantas</a>
        <nav>
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Konsultantas</a>
            <a href="/instrukcijos" class="{{ request()->is('instrukcijos') ? 'active' : '' }}">Instrukcijos</a>
            <a href="/kontaktai" class="{{ request()->is('kontaktai') ? 'active' : '' }}">Pagalba</a>
        </nav>
    </div>
</header>
<main>@yield('content')</main>
<footer>Konsultantas yra dirbtinio intelekto asistentas ir atsako pagal butenta.lt instrukcijas. Svarbius dalykus pasitikslinkite su buhalteriu ar Būtenta pagalbos centru.</footer>
@stack('scripts')
</body>
</html>
