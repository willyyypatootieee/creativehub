
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">
    <a href="{{ route('products.index') }}" class="detail-button">
        Kembali ke Produk
    </a>

    <div class="product-card" style="max-width: 700px; margin: 35px auto;">
        <div class="product-image" style="height: 280px;">
            {{ $product['name'] }}
        </div>

        <div class="product-info">
            <p class="subtitle">CREATIVEHUB SERVICE</p>

            <h1>{{ $product['name'] }}</h1>

            <p>{{ $product['description'] }}</p>

            <div class="product-bottom">
                <strong>{{ $product['price'] }}</strong>

                <a href="#" class="detail-button">
                    Pesan Jasa
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
