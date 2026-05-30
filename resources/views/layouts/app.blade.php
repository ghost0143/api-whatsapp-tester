<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>KPrimeSMS — Testeur WhatsApp API</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<header class="topbar">
    <div class="container">
        <div class="topbar-brand">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#25D366" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
            </svg>
            <span class="topbar-title">KPrimeSMS <span class="badge-api">WhatsApp API</span></span>
        </div>
        <span class="topbar-sub">Testeur interactif</span>
    </div>
</header>

<main class="container main-content">
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        Base URL : <code>https://api.kprimesms.com/v1</code> &nbsp;·&nbsp; Documentation officielle KPrimeSMS
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
