@php
    $currentUser = auth()->user();
    $isMarketplaceUser = $currentUser?->role === \App\Enums\UserRole::User;
    $isAdmin = (bool) $currentUser?->isAdminOperator();
    $cartItemCount = $isMarketplaceUser ? $currentUser->cart?->items()->sum('quantity') ?? 0 : 0;
    $q = request()->routeIs('catalog.*') ? (string) request()->query('q') : '';
    // Kategori ini belum ada di database, jadi sementara memakai pencarian judul produk.
    $menu = ['Semua' => null, 'Pria' => 'pria', 'Wanita' => 'wanita', 'Vintage' => 'vintage', 'Sepatu & Tas' => 'sepatu'];
    $sellUrl = $currentUser ? route('my-products.create') : route('login');
@endphp

<nav class="rl-nav" aria-label="Navigasi utama">
    <div class="rl-wrap rl-nav__row">
        <a class="rl-wordmark" href="{{ route('home') }}" aria-label="RELOO, beranda">RELOO</a>

        <div class="rl-cats">
            @foreach ($menu as $label => $term)
                <a href="{{ route('catalog.index', $term ? ['q' => $term] : []) }}"
                    @if (request()->routeIs('catalog.index') && $q === (string) $term) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>

        <form class="rl-search d-none d-md-flex" role="search" method="GET" action="{{ route('catalog.index') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6.500"/><path d="m16 16 4 4"/></svg>
            <input type="search" name="q" maxlength="100" value="{{ $q }}" aria-label="Cari produk" placeholder="Cari item vintage, brand, atau @seller...">
        </form>

        <div class="rl-actions">
            @unless ($isAdmin)
                <a class="rl-sell d-none d-md-inline-flex" href="{{ $sellUrl }}">+ Jual Barang</a>
            @endunless
            <button type="button" class="rl-icon d-md-none" data-bs-toggle="offcanvas" data-bs-target="#rlDrawer" aria-controls="rlDrawer" aria-label="Cari produk"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="6.500"/><path d="m16 16 4 4"/></svg></button>
            @if ($isAdmin)
                <a class="rl-sell" href="{{ route('admin.dashboard') }}">Panel Admin</a>
            @else
                <button type="button" class="rl-icon d-none d-sm-inline-flex" disabled title="Wishlist segera hadir" aria-label="Wishlist (segera hadir)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20s-8-4.6-8-10.4A4.4 4.4 0 0 1 12 7a4.400 4.4 0 0 1 8 2.600C20 15.4 12 20 12 20Z"/></svg></button>
                <a class="rl-icon d-none d-sm-inline-flex" href="{{ $currentUser ? route('conversations.index') : route('login') }}" aria-label="Chat dan nego"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-11.3 6.400L4 20l1.5-4.200A7.5 7.5 0 1 1 20 11.5Z"/></svg></a>
            @endif
            @if ($isMarketplaceUser)
                <a class="rl-icon" href="{{ route('cart.index') }}" aria-label="Keranjang, {{ $cartItemCount }} barang">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.200 10.200a2 2 0 0 0 2 1.600h7.700a2 2 0 0 0 1.900-1.400L20 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="17" cy="20" r="1"/></svg>
                    @if ($cartItemCount > 0)<span class="rl-count">{{ $cartItemCount }}</span>@endif
                </a>
                <div class="nav-item dropdown notification-dropdown" data-notification-menu
                            data-poll-url="{{ route('notifications.poll') }}"
                            data-read-all-url="{{ route('notifications.read-all') }}"
                            data-read-url-template="{{ route('notifications.read', ['notification' => '__notification__']) }}">
                            <button class="btn notification-toggle" type="button" data-bs-toggle="dropdown"
                                data-bs-auto-close="outside" aria-expanded="false" aria-haspopup="true"
                                aria-controls="marketplaceNotificationsMenu"
                                aria-label="Notifikasi, {{ $unreadNotificationCount }} belum dibaca"
                                data-notification-toggle>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                                    <path d="M10 21h4"></path>
                                </svg>
                                <span class="notification-toggle-label d-lg-none">Notifikasi</span>
                                @if ($unreadNotificationCount > 0)
                                    <span class="notification-count" aria-hidden="true"
                                        data-notification-badge>{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end notification-menu"
                                id="marketplaceNotificationsMenu">
                                <div
                                    class="notification-menu-heading d-flex align-items-center justify-content-between gap-2">
                                    <span>Notifikasi</span>
                                    <form method="POST" action="{{ route('notifications.read-all') }}"
                                        data-notification-action="read-all">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-link btn-sm p-0 notification-read-all">Tandai semua
                                            dibaca</button>
                                    </form>
                                </div>
                                <div class="notification-feedback" role="status" aria-live="polite" hidden
                                    data-notification-feedback></div>
                                <div class="notification-list">
                                    @forelse($navbarNotifications as $notification)
                                        <div @class(['notification-item', 'is-unread' => $notification['unread']]) data-notification-item
                                            data-unread="{{ $notification['unread'] ? 'true' : 'false' }}">
                                            <form method="POST"
                                                action="{{ route('notifications.read', $notification['id']) }}"
                                                data-notification-action="read-one"
                                                data-notification-url="{{ $notification['url'] ?? '' }}">
                                                @csrf
                                                <button type="submit" class="notification-item-button">
                                                    <span
                                                        class="notification-item-title">{{ $notification['title'] }}</span>
                                                    <span
                                                        class="notification-item-message">{{ $notification['message'] }}</span>
                                                </button>
                                            </form>
                                            <div class="notification-item-meta">
                                                <time
                                                    datetime="{{ $notification['created_at'] }}">{{ $notification['time_label'] }}</time>
                                                @if ($notification['unread'])
                                                    <span class="notification-unread-dot" aria-label="Belum dibaca"
                                                        title="Belum dibaca"></span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <p class="notification-empty" data-notification-empty>Belum ada notifikasi</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                <div class="nav-item dropdown profile-dropdown ms-lg-1" data-hover-dropdown>
                            <button class="btn profile-menu-toggle d-flex align-items-center gap-2 "
                                type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="Menu akun {{ $currentUser->name }}">
                                @include('components.user-avatar', [
                                    'user' => $currentUser,
                                    'size' => 'sm',
                                ])
                                <span class="d-none">
                                    <span class="d-block small fw-semibold lh-sm">{{ $currentUser->name }}</span>
                                    <span class="d-block text-muted-reloo profile-menu-program">Akun mahasiswa PCR</span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end profile-menu p-2">
                                <div class="profile-menu-heading d-flex align-items-center gap-2 px-2 py-2 mb-1">
                                    @include('components.user-avatar', [
                                        'user' => $currentUser,
                                        'size' => 'md',
                                    ])
                                    <div class="min-w-0">
                                        <div class="fw-semibold text-truncate">{{ $currentUser->name }}</div>
                                        <div class="small text-muted-reloo text-truncate">{{ $currentUser->email }}</div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('profile.show') }}">Profil Saya</a>
                                <a class="dropdown-item" href="{{ route('my-products.index') }}">Produk Saya</a>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">Pesanan Aktif</a>
                                <a class="dropdown-item" href="{{ route('seller.orders.index') }}">Pesanan Masuk</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Keluar</button>
                                </form>
                            </div>
                        </div>
            @endif
            @guest
                <a class="rl-login" href="{{ route('login') }}">Masuk</a>
            @endguest
            <button type="button" class="rl-icon rl-burger" data-bs-toggle="offcanvas" data-bs-target="#rlDrawer" aria-controls="rlDrawer" aria-label="Buka menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end rl-drawer" tabindex="-1" id="rlDrawer" aria-labelledby="rlDrawerTitle">
    <div class="offcanvas-header">
        <span class="rl-wordmark" id="rlDrawerTitle">RELOO</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body">
        <form class="rl-search d-flex mb-3" role="search" method="GET" action="{{ route('catalog.index') }}">
            <input type="search" name="q" maxlength="100" value="{{ $q }}" aria-label="Cari produk" placeholder="Cari item vintage, brand, atau @seller...">
        </form>
        @foreach ($menu as $label => $term)
            <a href="{{ route('catalog.index', $term ? ['q' => $term] : []) }}">{{ $label }}</a>
        @endforeach
        <hr>
        @unless ($isAdmin)
            <a href="{{ $currentUser ? route('conversations.index') : route('login') }}">Chat dan nego</a>
            <a class="rl-sell mt-3" href="{{ $sellUrl }}">+ Jual Barang</a>
        @endunless
        @guest
            <a href="{{ route('register') }}">Daftar akun</a>
        @endguest
    </div>
</div>
