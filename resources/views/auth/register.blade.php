@extends('layouts.app')

@section('content')
    <main class="auth-page">
        <aside class="auth-poster auth-poster-register">
            <p class="kicker">KREATIFHUB / RUANG UNTUK BERTUMBUH</p>
            <h1>Ide yang baik<br>butuh <em>ruang</em><br>untuk hidup.</h1>
            <div class="poster-note">
                <i data-lucide="shapes"></i>
                <span>Cari kolaborator, mulai menjual jasa, dan buat karya yang berarti.</span>
            </div>
        </aside>

        <section class="auth-panel">
            <form class="auth-card auth-card-register" method="POST" action="{{ route('register.store') }}">
                @csrf

                <p class="auth-overline">BUAT AKUN</p>
                <h1>Mulai dari sini.</h1>
                <p>Bergabung sebagai klien atau kreator dalam beberapa langkah sederhana.</p>

                <label>
                    Nama lengkap
                    <input name="name" value="{{ old('name') }}" required autofocus placeholder="Nama kamu">
                </label>
                @error('name')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

                <label>
                    Alamat email
                    <input name="email" type="email" value="{{ old('email') }}" required placeholder="kamu@studio.com">
                </label>
                @error('email')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

                <label>
                    Saya ingin
                    <select name="role" required>
                        <option value="buyer" @selected(old('role', 'buyer') === 'buyer')>Mencari talenta kreatif</option>
                        <option value="freelancer" @selected(old('role') === 'freelancer')>Menawarkan jasa kreatif</option>
                    </select>
                </label>
                @error('role')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

                <label>
                    Kata sandi
                    <input name="password" type="password" required placeholder="Minimal 8 karakter">
                </label>
                @error('password')
                    <p class="auth-error">{{ $message }}</p>
                @enderror

                <label>
                    Konfirmasi kata sandi
                    <input name="password_confirmation" type="password" required placeholder="Ulangi kata sandi">
                </label>

                <button type="submit">Buat akun <i data-lucide="arrow-right"></i></button>
                <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a></p>
            </form>
        </section>
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
@endsection
