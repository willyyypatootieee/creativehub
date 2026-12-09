
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="checkout-page">

    <a href="{{ route('products.show', $product->id) }}" class="detail-back">
        &larr; Kembali ke Detail Jasa
    </a>

    <div class="checkout-container">

        <div class="checkout-form">
            <span class="users-subtitle">CREATIVEHUB CHECKOUT</span>

            <h1>Pesan Layanan</h1>
            <p>Periksa pesananmu sebelum melanjutkan pembayaran.</p>

            @if ($errors->any())
                <div class="checkout-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('checkout.store', $product->id) }}" method="POST">
                @csrf

                <button type="submit" class="checkout-submit">
                    Lanjutkan ke Pembayaran
                </button>
            </form>
        </div>

        <div class="checkout-summary">
            <h2>Ringkasan Pesanan</h2>

            <div class="checkout-product">
                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->title }}"
                    >
                @endif

                <div>
                    <h3>{{ $product->title }}</h3>
                    <p>{{ $product->category->name ?? 'Tanpa Kategori' }}</p>
                </div>
            </div>

            <div class="checkout-summary-detail">
                <span>Freelancer</span>
                <strong>{{ $product->user->name ?? 'Tidak diketahui' }}</strong>
            </div>

            <div class="checkout-total">
                <span>Total Harga</span>
                <strong>
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </strong>
            </div>
        </div>

    </div>
</section>
@endsection
