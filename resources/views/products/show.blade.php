
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="product-detail-page">

    <a href="{{ route('products.index') }}" class="detail-back">
        &larr; Kembali ke Marketplace
    </a>

    <div class="product-detail-container">

        <div class="product-detail-image">
            @if ($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->title }}"
                >
            @else
                <div class="product-image-placeholder">
                    {{ $product->category->name ?? 'Jasa Kreatif' }}
                </div>
            @endif
        </div>

        <div class="product-detail-info">

            <span class="product-detail-category">
                {{ $product->category->name ?? 'Tanpa Kategori' }}
            </span>

            <h1>{{ $product->title }}</h1>

            <p class="product-detail-description">
                {{ $product->description }}
            </p>

            <div class="product-detail-seller">
                <span>Disediakan oleh</span>

                <h3>
                    {{ $product->user->name ?? 'Freelancer' }}
                </h3>

                @if ($product->user)
                    <a href="{{ route('users.show', $product->user->id) }}"
                       class="seller-view-profile">
                        Lihat Profil Freelancer &rarr;
                    </a>
                @endif
            </div>

            <div class="product-detail-price">
                <span>Harga layanan</span>
                <h2>
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </h2>
            </div>

            @error('payment')
                <p class="payment-status-notice">{{ $message }}</p>
            @enderror

            @auth
                @if (auth()->user()->hasRole('buyer'))
                    <a href="{{ route('checkout.show', $product->id) }}"
                       class="product-order-button">
                        Pesan Layanan
                    </a>
                @else
                    <span class="product-checkout-note">
                        Akun pembeli diperlukan untuk memesan.
                    </span>
                @endif
            @else
                <a href="{{ route('login') }}" class="product-order-button">
                    Masuk untuk Memesan
                </a>
            @endauth

        </div>
    </div>
</section>
@endsection
