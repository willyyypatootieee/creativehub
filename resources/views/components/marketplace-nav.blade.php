@props(['category' => '', 'search' => ''])

<header class="market-header">
    <nav class="market-nav" aria-label="Navigasi utama">
        <a class="market-logo" href="{{ route('home') }}">kreatifhub<span>.</span></a>

        <details class="market-categories">
            <summary>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                Kategori
            </summary>
            <div class="market-menu">
                <a href="{{ route('products.index') }}">Semua layanan</a>
                @foreach (\App\Models\Listing::CATEGORIES as $option)
                    <a href="{{ route('products.index', ['category' => $option]) }}" @if ($category === $option) aria-current="true" @endif>{{ $option }}</a>
                @endforeach
                <a href="{{ route('users.index') }}">Talenta</a>
            </div>
        </details>

        <form class="market-search" method="GET" action="{{ route('products.index') }}" role="search" data-page-form>
            @if ($category)<input type="hidden" name="category" value="{{ $category }}">@endif
            <input type="search" name="search" aria-label="Cari layanan" placeholder="Layanan apa yang kamu cari?" value="{{ $search }}">
            <button type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
            </button>
        </form>

        <div class="market-nav-links">
            <a class="market-nav-talent" href="{{ route('users.index') }}">Talenta</a>
            @guest
                <a href="{{ route('login') }}">Masuk</a>
                <a class="market-nav-button" href="{{ route('register') }}">Daftar</a>
            @else
                <a class="market-nav-button" href="{{ route(match (auth()->user()->role) { 'admin' => 'admin.dashboard', 'freelancer' => 'freelancer.dashboard', default => 'buyer.dashboard' }) }}">Dasbor</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="market-nav-logout">Keluar</button>
                </form>
            @endguest
        </div>
    </nav>
</header>
