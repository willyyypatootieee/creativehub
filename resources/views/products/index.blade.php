
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">

    <div class="products-header">
        <p class="subtitle">CREATIVEHUB MARKETPLACE</p>
        <h1>Temukan Jasa Kreatif</h1>
        <p>Temukan layanan kreatif terbaik dari para freelancer.</p>
    </div>

    {{-- Pencarian dan Filter --}}
    <form action="{{ route('products.index') }}" method="GET" class="products-filter">

        <div class="search-box">
            <input
                type="text"
                name="search"
                placeholder="Cari jasa atau nama freelancer..."
                value="{{ request('search') }}"
            >
            <button type="submit">Cari</button>
        </div>

        <div class="filter-options">
            <select name="category">
                <option value="">Semua Kategori</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort">
                <option value="">Urutkan</option>
                <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>
                    Harga Terendah
                </option>
                <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>
                    Harga Tertinggi
                </option>
            </select>

            <button type="submit" class="filter-button">Terapkan Filter</button>

            <a href="{{ route('products.index') }}" class="reset-button">Reset</a>
        </div>
    </form>

    {{-- Jumlah Layanan --}}
    <div class="products-result">
        <h2>Daftar Layanan Kreatif</h2>
        <p>{{ $products->total() }} layanan ditemukan</p>
    </div>

    {{-- Daftar Jasa dari Database --}}
    <div class="products-grid">

        @forelse ($products as $product)
            <div class="product-card">

                <div class="product-image">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->title }}"
                            loading="lazy"
                        >
                    @else
                        <div class="product-image-placeholder">
                            <span>{{ $product->category->name ?? 'Jasa Kreatif' }}</span>
                        </div>
                    @endif

                    <span>{{ $product->category->name ?? 'Tanpa Kategori' }}</span>
                </div>

                <div class="product-info">
                    <h3>{{ $product->title }}</h3>

                    <p>{{ Str::limit($product->description, 100) }}</p>

                    <p class="product-seller">
                        Freelancer: {{ $product->user->name ?? 'Tidak diketahui' }}
                    </p>

                    <div class="product-bottom">
                        <strong>
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </strong>

                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="detail-button"
                        >
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>

        @empty
            <div class="empty-state">
                <h3>Jasa Belum Tersedia</h3>
                <p>Belum ada jasa yang sesuai dengan pencarianmu.</p>
                <a href="{{ route('products.index') }}">Lihat Semua Jasa</a>
            </div>
        @endforelse

    </div>

    <div class="products-pagination">
        {{ $products->links() }}
    </div>

</section>
@endsection
