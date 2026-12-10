@extends('layouts.app')

@php($imageEditing = $category === 'Image Editing')
@section('title', ($category ?: 'Jelajahi Layanan').' | KreatifHub')
@section('styles')<link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">@endsection

@section('navigation')
    <x-marketplace-nav :category="$category" :search="$search" />
@endsection

@section('content')
    <main class="market-wrap market-catalog">
        <nav class="market-breadcrumb" aria-label="Jejak navigasi">
            <a href="{{ route('home') }}" aria-label="Beranda"><i data-lucide="house"></i></a><span>/</span>
            @if ($imageEditing)
                <a href="{{ route('products.index', ['category' => 'Graphics & Design']) }}">Graphics &amp; Design</a>
            @else
                <a href="{{ route('products.index') }}">Layanan</a>
            @endif
        </nav>
        <h1>{{ $category ?: 'Jelajahi Layanan' }}</h1>
        <p class="market-subtitle">{{ $imageEditing ? 'Sempurnakan visualmu bersama editor profesional, dari foto produk hingga potret.' : 'Temukan talenta independen untuk mewujudkan proyek kreatifmu.' }}</p>

        <nav class="market-specialties" aria-label="{{ $imageEditing ? 'Spesialisasi edit foto' : 'Kategori layanan' }}">
            @php($icons = $imageEditing ? ['camera', 'images', 'scan-face', 'image-up', 'shirt'] : ['image', 'pen-tool', 'video', 'messages-square', 'notebook-pen', 'code', 'camera', 'megaphone'])
            @foreach ($imageEditing ? $specialties : $categories as $option)
                <a href="{{ route('products.index', $imageEditing ? ['category' => $category, 'specialty' => $option] : ['category' => $option]) }}" @class(['selected' => $option === $specialty || $option === $category])>
                    <span><i data-lucide="{{ $icons[$loop->index] ?? 'tag' }}"></i></span>{{ $option }}
                </a>
            @endforeach
        </nav>

        <form class="market-filter-form" method="GET" action="{{ route('products.index') }}" data-page-form>
            @if ($search)<input type="hidden" name="search" value="{{ $search }}">@endif
            @if ($category)<input type="hidden" name="category" value="{{ $category }}">@endif
            <div class="market-filters">
                <a href="{{ route('products.index', $category ? ['category' => $category] : []) }}"><i data-lucide="sliders-horizontal"></i> Semua</a>
                <label>Budget
                    <select name="budget" aria-label="Budget maksimum">
                        <option value="">Semua harga</option>
                        @foreach ([150000, 250000, 500000, 1000000] as $amount)
                            <option value="{{ $amount }}" @selected($budget === $amount)>≤ Rp{{ number_format($amount, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </label>
                @if ($imageEditing)
                    <label>Spesialisasi
                        <select name="specialty" aria-label="Spesialisasi">
                            <option value="">Semua</option>
                            @foreach ($specialties as $option)<option @selected($specialty === $option)>{{ $option }}</option>@endforeach
                        </select>
                    </label>
                @endif
                <button type="submit">Terapkan</button>
            </div>
            <div class="market-results">
                <p>{{ number_format($listings->total(), 0, ',', '.') }} layanan @if ($search) untuk “{{ $search }}” @endif</p>
                <label>Urutkan:
                    <select name="sort" aria-label="Urutkan layanan" onchange="this.form.requestSubmit()">
                        @foreach (['popular' => 'Terlaris', 'rating' => 'Rating tertinggi', 'low' => 'Harga terendah', 'high' => 'Harga tertinggi', 'newest' => 'Terbaru'] as $value => $label)
                            <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </form>

        <div class="market-listings">
            @forelse ($listings as $listing)
                <article class="market-card">
                    <div class="market-media">
                        <a class="market-cover" href="{{ route('products.show', $listing) }}" aria-label="{{ $listing->title }}">
                            @if ($listing->image_url)<img src="{{ $listing->image_url }}" alt="" loading="{{ $loop->index < 4 ? 'eager' : 'lazy' }}">@endif
                        </a>
                        @if (auth()->user()?->hasRole('buyer'))
                            @php($saved = in_array($listing->id, $savedListingIds, true))
                            <form method="POST" action="{{ route($saved ? 'buyer.listings.destroy' : 'buyer.listings.store', $listing) }}">
                                @csrf
                                @if ($saved) @method('DELETE') @endif
                                <button type="submit" class="market-heart" aria-label="{{ $saved ? 'Hapus dari simpanan' : 'Simpan layanan' }}" aria-pressed="{{ $saved ? 'true' : 'false' }}"><i data-lucide="heart"></i></button>
                            </form>
                        @elseif (auth()->guest())
                            <a href="{{ route('login') }}" class="market-heart" aria-label="Masuk untuk menyimpan layanan"><i data-lucide="heart"></i></a>
                        @endif
                    </div>
                    <a class="market-seller" href="{{ route('users.show', $listing->freelancer) }}">
                        <span>{{ mb_substr($listing->freelancer->name, 0, 1) }}</span>{{ $listing->freelancer->name }}
                        @if ($listing->specialty)<small>{{ $listing->specialty }}</small>@endif
                    </a>
                    <h2><a href="{{ route('products.show', $listing) }}">{{ $listing->title }}</a></h2>
                    <p class="market-rating">@if ($listing->reviews_count)<strong>★ {{ number_format($listing->reviews_avg_rating, 1) }}</strong> ({{ $listing->reviews_count }}) @else Belum ada ulasan @endif</p>
                    <div class="market-card-footer">
                        <strong class="market-price">Mulai Rp{{ number_format($listing->price, 0, ',', '.') }}</strong>
                        @if (auth()->guest() || auth()->user()?->hasRole('buyer'))
                            <a class="market-order-button" href="{{ route('checkout.show', $listing) }}">Pesan layanan</a>
                        @else
                            <a class="market-order-button market-order-button-secondary" href="{{ route('products.show', $listing) }}">Lihat detail</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="market-empty"><h2>Belum ada layanan yang cocok</h2><p>Coba kata kunci lain atau hapus filter.</p><a href="{{ route('products.index') }}">Lihat semua layanan</a></div>
            @endforelse
        </div>
        {{ $listings->links('pagination::simple-bootstrap-5') }}
    </main>
@endsection
