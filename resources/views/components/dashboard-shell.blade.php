@props([
    'role' => 'buyer',
    'active' => 'dashboard',
    'title' => 'Dashboard | KreatifHub',
    'ctaLabel' => null,
    'ctaHref' => null,
    'ctaModal' => null,
    'searchPlaceholder' => 'Cari layanan, pesanan, atau kreator...',
])

@php
    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 1));
    $isSeller = $role === 'seller';

    $navItems = $isSeller
        ? [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('freelancer.dashboard')],
            ['key' => 'orders', 'label' => 'Pesanan', 'icon' => 'shopping-bag', 'href' => route('orders.index')],
            ['key' => 'messages', 'label' => 'Pesan', 'icon' => 'message-circle', 'href' => route('freelancer.messages')],
            ['key' => 'listings', 'label' => 'Listings', 'icon' => 'layers-3', 'href' => route('freelancer.listings')],
            ['key' => 'reviews', 'label' => 'Reviews', 'icon' => 'star', 'href' => route('freelancer.reviews')],
            ['key' => 'settings', 'label' => 'Settings', 'icon' => 'settings-2', 'href' => route('freelancer.settings')],
        ]
        : [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'href' => route('buyer.dashboard')],
            ['key' => 'orders', 'label' => 'Pesanan', 'icon' => 'shopping-bag', 'href' => route('orders.index')],
            ['key' => 'messages', 'label' => 'Pesan', 'icon' => 'message-circle', 'href' => route('buyer.messages')],
            ['key' => 'listings', 'label' => 'Listings', 'icon' => 'bookmark', 'href' => route('buyer.listings')],
            ['key' => 'reviews', 'label' => 'Reviews', 'icon' => 'star', 'href' => route('buyer.reviews')],
            ['key' => 'settings', 'label' => 'Settings', 'icon' => 'settings-2', 'href' => route('buyer.settings')],
        ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>
        <link rel="stylesheet" href="{{ asset('css/dashboard-shell.css') }}">
        <link rel="stylesheet" href="{{ asset('css/components/marketplace-nav.css') }}">
        @stack('styles')
    </head>
    <body>
        <x-marketplace-nav />
        <div class="kh-shell" data-kh-shell>
            <div class="kh-backdrop" data-kh-backdrop></div>

            <aside class="kh-sidebar" data-kh-sidebar aria-label="Navigasi dasbor">
                <div class="kh-sidebar-top">
                    <a href="{{ route('home') }}" class="kh-brand">
                        <span class="kh-brand-mark">KH</span>
                        <span class="kh-brand-text">Kreatif<span>Hub.</span></span>
                    </a>
                    <button type="button" class="kh-collapse-btn" data-kh-collapse aria-label="Perkecil sidebar">
                        <i data-lucide="chevron-left"></i>
                    </button>
                </div>

                <div class="kh-role-pill">
                    <div class="kh-role-avatar">{{ $initial }}</div>
                    <div class="kh-role-meta">
                        <strong>{{ $user?->name ?? 'Pengguna' }}</strong>
                        <span>{{ $isSeller ? 'Seller / Kreator' : 'Buyer / Klien' }}</span>
                    </div>
                </div>

                <p class="kh-nav-label">Menu</p>

                <nav class="kh-nav">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            @class(['kh-nav-link', 'is-active' => $active === $item['key']])
                        >
                            <i data-lucide="{{ $item['icon'] }}"></i>
                            <span class="kh-nav-text">{{ $item['label'] }}</span>
                            @if (!empty($item['badge']))
                                <span class="kh-nav-badge">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="kh-sidebar-footer">
                    <a href="{{ route('home') }}" class="kh-nav-link">
                        <i data-lucide="globe"></i>
                        <span class="kh-nav-text">Beranda</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="kh-nav-link kh-logout-btn">
                            <i data-lucide="log-out"></i>
                            <span class="kh-nav-text">Keluar</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="kh-workspace">
                <header class="kh-topbar">
                    <div class="kh-topbar-left">
                        <button type="button" class="kh-mobile-menu-btn" data-kh-mobile-toggle aria-label="Buka menu">
                            <i data-lucide="menu"></i>
                        </button>
                    </div>

                    <div class="kh-topbar-right">
                        @if ($ctaModal)
                            <button type="button" class="kh-btn kh-btn-primary" data-kh-open-modal="{{ $ctaModal }}">
                                <i data-lucide="plus"></i>
                                <span class="kh-topbar-cta-text">{{ $ctaLabel }}</span>
                            </button>
                        @elseif ($ctaHref && $ctaLabel)
                            <a href="{{ $ctaHref }}" class="kh-btn kh-btn-primary">
                                <i data-lucide="compass"></i>
                                <span class="kh-topbar-cta-text">{{ $ctaLabel }}</span>
                            </a>
                        @endif

                        <button type="button" class="kh-icon-btn" aria-label="Notifikasi">
                            <i data-lucide="bell"></i>
                            <span class="kh-dot"></span>
                        </button>

                        <a
                            href="{{ $isSeller ? route('freelancer.settings') : route('buyer.settings') }}"
                            class="kh-user-chip"
                        >
                            <span class="kh-user-chip-avatar">{{ $initial }}</span>
                            <span class="kh-user-chip-name">{{ str($user?->name ?? 'User')->before(' ') }}</span>
                        </a>
                    </div>
                </header>

                <main class="kh-content">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <script src="https://unpkg.com/lucide@latest"></script>
        <script>lucide.createIcons();</script>
        <script src="{{ asset('js/dashboard-shell.js') }}" defer></script>
        @stack('scripts')
    </body>
</html>
