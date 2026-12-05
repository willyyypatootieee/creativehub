@extends('layouts.app')

@section('content')
    <main class="auth-page">
        <aside class="auth-poster">
            <p class="kicker">KREATIFHUB / AKSES ANGGOTA</p>
            <h1>Karya baik<br>dimulai dari<br><em>kecocokan.</em></h1>
            <div class="poster-note">
                <i data-lucide="sparkles"></i>
                <span>Terhubung dengan orang yang memahami kebutuhanmu.</span>
            </div>
        </aside>

        <section class="auth-panel">
            <form class="auth-card" method="POST" action="{{ route('login.store') }}">
                @csrf

                <p class="auth-overline">SELAMAT DATANG KEMBALI</p>
                <h1>Masuk ke duniamu.</h1>
                <p>Lanjutkan kolaborasi hebat yang sudah kamu mulai.</p>

                @error('email')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

                <label>
                    Alamat email
                    <input name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="kamu@studio.com">
                </label>

                <label>
                    Kata sandi
                    <input name="password" type="password" required placeholder="••••••••">
                </label>

                <div class="auth-row">
                    <label class="auth-check"><input name="remember" type="checkbox" value="1"> Ingat saya</label>
                    <a href="#">Lupa kata sandi?</a>
                </div>

                <button type="submit">Masuk ke KreatifHub <i data-lucide="arrow-right"></i></button>
                <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Buat akun</a></p>
            </form>
        </section>
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
@endsection
