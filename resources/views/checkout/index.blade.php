
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="checkout-page">

    <a href="{{ route('products.show', $id) }}" class="detail-back">
        &larr; Kembali ke Produk
    </a>

    <div class="checkout-container">

        <div class="checkout-form">
            <span class="users-subtitle">CREATIVEHUB CHECKOUT</span>

            <h1>Pesan Layanan</h1>
            <p>Lengkapi informasi berikut untuk melanjutkan pemesanan.</p>

            @if (session('success'))
                <div class="checkout-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="checkout-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('checkout.store', $id) }}" method="POST">
                @csrf

                <div class="checkout-field">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="checkout-field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email aktif"
                        required
                    >
                </div>

                <div class="checkout-field">
                    <label for="catatan">Catatan Pesanan</label>
                    <textarea
                        id="catatan"
                        name="catatan"
                        rows="4"
                        placeholder="Jelaskan kebutuhan layananmu..."
                    >{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="checkout-submit">
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>

        <div class="checkout-summary">
            <h2>Ringkasan Pesanan</h2>

            <div class="checkout-product">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">

                <div>
                    <h3>{{ $product['name'] }}</h3>
                    <p>{{ $product['category'] }}</p>
                </div>
            </div>

            <div class="checkout-summary-detail">
                <span>Penyedia Layanan</span>
                <strong>{{ $product['seller'] }}</strong>
            </div>

            <div class="checkout-summary-detail">
                <span>Rating</span>
                <strong>★ {{ $product['rating'] }}</strong>
            </div>

            <div class="checkout-total">
                <span>Total Harga</span>
                <strong>{{ $product['price'] }}</strong>
            </div>
        </div>

    </div>
</section>
@endsection
