
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">
    <div class="products-header">
        <p class="subtitle">CREATIVEHUB MARKETPLACE</p>
        <h1>Temukan Jasa Kreatif</h1>
        <p>
            Temukan layanan kreatif terbaik untuk membantu
            mewujudkan ide dan kebutuhanmu.
        </p>
    </div>

    <div class="products-grid">
        @foreach ($products as $productId => $product)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy">
                    <span>{{ $product['category'] }}</span>
                </div>

                <div class="product-info">
                    <h3>{{ $product['name'] }}</h3>
                    <p>{{ $product['description'] }}</p>
                    <p class="product-seller">{{ $product['seller'] }} · ★ {{ $product['rating'] }} ({{ $product['reviews'] }})</p>

                    <div class="product-bottom">
                        <strong>{{ $product['price'] }}</strong>
                        <a href="{{ route('products.show', $productId) }}"
                        class="detail-button">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
        @empty
    <div class="empty-state">
        <div class="empty-state-icon">📦</div>
        <h3>Produk Belum Tersedia</h3>
        <p>Belum ada layanan yang bisa ditampilkan saat ini.</p>
        <a href="{{ route('users.index') }}">Lihat Freelancer</a>
    </div>
@endforelse
    </div>
</section>
@endsection
