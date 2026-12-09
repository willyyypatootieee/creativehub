<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'KreatifHub')</title>

        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/components/marketplace-nav.css') }}">
        <x-page-navigation />

        @yield('styles')
    </head>
    <body data-page-navigation>
        @section('navigation')
            <x-marketplace-nav />
        @show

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
