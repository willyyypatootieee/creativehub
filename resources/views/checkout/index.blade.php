
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">

    <a href="{{ url('/products') }}" class="detail-button">
        ← Kembali ke Produk
    </a>

    <div class="product-card" style="max-width: 850px; margin: 35px auto;">
        <div class="product-info">

            <p class="subtitle">CREATIVEHUB ORDER</p>
            <h1>Checkout Pesanan</h1>

            <p style="margin-top: 10px;">
                Periksa layanan yang akan kamu pesan.
            </p>

            <div style="margin-top: 25px; padding: 20px; background: #f7f5fa; border-radius: 12px;">
                <h3>Ringkasan Pesanan</h3>

                <p style="margin-top: 15px;">
                    Nama layanan: <strong>{{ $product['name'] }}</strong>
                </p>

                <p style="margin-top: 10px;">
                    Harga:
                    <strong style="color: #7560a8;">
                        {{ $product['price'] }}
                    </strong>
                </p>
            </div>

            <form action="{{ route('checkout.store', request()->route('id')) }}"
                  method="POST"
                  style="margin-top: 25px;">

                @csrf

                <h3>Informasi Pemesan</h3>

                <div style="margin-top: 15px;">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap"
                           required
                           style="width: 100%; padding: 12px; margin-top: 8px;">
                    @error('nama')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-top: 15px;">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           required
                           style="width: 100%; padding: 12px; margin-top: 8px;">
                    @error('email')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-top: 15px;">
                    <label>Detail Kebutuhan</label>
                    <textarea name="catatan"
                              placeholder="Jelaskan kebutuhan layanan kamu..."
                              rows="4"
                              style="width: 100%; padding: 12px; margin-top: 8px;">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="detail-button"
                        style="margin-top: 25px; border: none; cursor: pointer;">
                    Konfirmasi Pesanan
                </button>

            </form>

            @if(session('success'))
                <p style="color: green; margin-top: 20px;">
                    {{ session('success') }}
                </p>
            @endif

        </div>
    </div>

</section>
@endsection

