
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">

    {{-- Header --}}
    <div class="products-header">
        <p class="subtitle">CREATIVEHUB MARKETPLACE</p>
        <h1>Temukan Jasa Kreatif</h1>
        <p>
            Temukan layanan kreatif terbaik untuk membantu
            mewujudkan ide dan kebutuhanmu.
        </p>
    </div>

    {{-- Search dan Filter --}}
    <form action="{{ route('products.index') }}"
          method="GET"
          class="products-filter">

        <div class="search-box">
            <input
                type="text"
                name="search"
                placeholder="Cari jasa kreatif..."
                value="{{ $search ?? '' }}"
            >
            <button type="submit">Cari</button>
        </div>

        <div class="filter-options">

            <select name="category">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category }}"
                        {{ ($selectedCategory ?? '') === $category ? 'selected' : '' }}
                    >
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <select name="sort">
                <option value="">Urutkan</option>
                <option value="low" {{ ($sort ?? '') === 'low' ? 'selected' : '' }}>
                    Harga Terendah
                </option>
                <option value="high" {{ ($sort ?? '') === 'high' ? 'selected' : '' }}>
                    Harga Tertinggi
                </option>
                <option value="rating" {{ ($sort ?? '') === 'rating' ? 'selected' : '' }}>
                    Rating Tertinggi
                </option>
            </select>

            <button type="submit" class="filter-button">
                Terapkan Filter
            </button>

            <a href="{{ route('products.index') }}" class="reset-button">
                Reset
            </a>

        </div>
    </form>

    {{-- Jumlah Produk --}}
    <div class="products-result">
        <h2>Daftar Layanan Kreatif</h2>
        <p>{{ count($products) }} layanan ditemukan</p>
    </div>

    {{-- Daftar Produk --}}
    @if (count($products) > 0)

        <div class="products-grid">

            @foreach ($products as $productId => $product)

                <div class="product-card">

                    <div class="product-image">
                        <img
                            src="{{ $product['image'] }}"
                            alt="{{ $product['name'] }}"
                            loading="lazy"
                        >

                        <span>{{ $product['category'] }}</span>
                    </div>

                    <div class="product-info">

                        <h3>{{ $product['name'] }}</h3>

                        <p>{{ $product['description'] }}</p>

                        <p class="product-seller">
                            {{ $product['seller'] }}
                            · ★ {{ $product['rating'] }}
                            ({{ $product['reviews'] }} ulasan)
                        </p>

                        <div class="product-bottom">

                            <strong>{{ $product['price'] }}</strong>

                            <a
                                href="{{ route('products.show', $productId) }}"
                                class="detail-button"
                            >
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @endforeach

        </div>

    @else

        <div class="products-empty">
            <h3>Produk Tidak Ditemukan</h3>
            <p>
                Maaf, layanan yang kamu cari belum tersedia.
                Coba gunakan kata kunci atau kategori lain.
            </p>

            <a href="{{ route('products.index') }}">
                Lihat Semua Produk
            </a>
        </div>

    @endif

</section>
@endsection
