<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'RELOO — Marketplace Mahasiswa PCR')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <x-reloo-navbar />

    <x-flash-alerts />

    <div id="main-content">
        @yield('content')
    </div>

    <footer class="container py-4 text-center small text-muted-reloo">RELOO · Marketplace mahasiswa Politeknik Caltex Riau</footer>

    <x-confirm-modal />
</body>
</html>
