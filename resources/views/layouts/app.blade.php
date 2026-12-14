<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'RELOO — Marketplace Mahasiswa PCR')</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <x-reloo-navbar />

    <x-flash-alerts />

    <div id="main-content">
        @yield('content')
    </div>

    <footer class="rl-footer">
        <div class="rl-wrap rl-footer__grid">
            <div>
                <span class="rl-wordmark">RELOO</span>
                <p>Marketplace preloved antar mahasiswa Politeknik Caltex Riau. Barang lama, pemilik baru.</p>
            </div>
            <nav aria-label="Bantuan">
                <details>
                    <summary>Cara transaksi</summary>
                    <p>Cari barang, tanyakan lewat chat, buat pesanan, lalu bertemu penjual di titik temu kampus. Cek barang sebelum menyelesaikan transaksi.</p>
                </details>
                <a href="{{ route('catalog.index') }}">Jelajahi katalog</a>
                @if (auth()->user()?->role === \App\Enums\UserRole::User)
                    <a href="{{ route('feedback.create') }}">Bantuan dan laporan</a>
                @endif
            </nav>
            <small>&copy; {{ date('Y') }} RELOO</small>
        </div>
    </footer>

    <x-confirm-modal />
</body>
</html>
