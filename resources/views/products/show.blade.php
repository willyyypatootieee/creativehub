@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
    <section class="products-page">
        <a href="{{ route('products.index') }}" class="detail-button">← Kembali ke Produk</a>

        <div class="product-card" style="max-width: 850px; margin: 35px auto;">
            <div class="product-info">
                <p class="subtitle">CREATIVEHUB SERVICE</p>
                <h1>{{ $product['name'] }}</h1>

                @error('payment')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <p style="margin-top: 15px;">{{ $product['description'] }}</p>

                <div style="margin-top: 30px;">
                    <p style="color: #777;">Harga layanan</p>
                    <h2 style="color: #7560a8;">{{ $product['price'] }}</h2>
                </div>

                <div style="margin-top: 30px;">
                    <h3>Informasi Layanan</h3>
                    <p style="margin-top: 10px;">
                        Layanan ini disediakan oleh penyedia jasa CreativeHub. Hubungi penyedia jasa untuk
                        mendiskusikan kebutuhan dan detail pengerjaan.
                    </p>
                </div>

                <div style="margin-top: 30px;">
                    @auth
                        @if (auth()->user()->hasRole('buyer'))
                            <form method="POST" action="{{ route('checkout.store', $id) }}">
                                @csrf
                                <button type="submit" class="detail-button">Bayar dengan Midtrans</button>
                            </form>
                        @else
                            <span class="product-checkout-note">Akun pembeli diperlukan untuk memesan.</span>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="detail-button">Masuk untuk memesan</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
