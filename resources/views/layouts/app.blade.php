<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'KreatifHub')</title>

        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        @yield('styles')
    </head>
    <body>
        <nav class="main-navbar">
            <div class="navbar-container">
                <a href="{{ route('home') }}" class="navbar-logo">Kreatif<span>Hub.</span></a>

                <div class="navbar-links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('products.index') }}">Layanan</a>
                    <a href="{{ route('users.index') }}">Talenta</a>
                    <a href="{{ route('register') }}">Jadi Kreator</a>
                    @auth
                        <a href="{{ auth()->user()->hasRole('freelancer') ? route('freelancer.dashboard') : route('buyer.dashboard') }}">Dasbor</a>
                    @endauth
                </div>

                @guest
                    <a href="{{ route('login') }}" class="navbar-button">Masuk</a>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="navbar-button" type="submit">Keluar</button>
                    </form>
                @endguest
            </div>
        </nav>

        @yield('content')

        <footer class="site-footer">
            <div class="footer-mark">KH<span>°</span></div>

            <div class="footer-intro">
                <p class="footer-kicker">KREATIFHUB / INDONESIA</p>
                <h2>Tempat ide baik<br>menemukan tangan terbaik.</h2>
            </div>

            <div class="footer-links">
                <div>
                    <p>JELAJAHI</p>
                    <a href="{{ route('products.index') }}">Layanan</a>
                    <a href="{{ route('users.index') }}">Talenta</a>
                    <a href="{{ route('register') }}">Jadi Kreator</a>
                </div>
                <div>
                    <p>IKUTI KAMI</p>
                    <a href="#">Instagram</a>
                    <a href="#">LinkedIn</a>
                    <a href="#">Behance</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ now()->year }} KreatifHub. Dibuat untuk karya yang berarti.</span>
                <span>Karya independen, dipertemukan dengan indah.</span>
            </div>
        </footer>
    </body>
</html>
