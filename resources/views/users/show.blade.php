@extends('layouts.app')
@section('title', $freelancer->name.' | KreatifHub')
@section('styles')<link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">@endsection
@section('content')
    <main class="market-wrap workspace">
        <a href="{{ route('users.index') }}">← Jelajahi talenta</a>
        <header><p>FREELANCER</p><h1>{{ $freelancer->name }}</h1></header>
        <h2>Layanan aktif</h2>
        <div class="market-listings">
            @forelse ($listings as $listing)
                <article class="market-card">
                    <a class="market-cover" href="{{ route('products.show', $listing) }}" aria-label="{{ $listing->title }}">
                        @if ($listing->image_url)<img src="{{ $listing->image_url }}" alt="" loading="lazy">@endif
                    </a>
                    <h3><a href="{{ route('products.show', $listing) }}">{{ $listing->title }}</a></h3>
                    <p>{{ $listing->reviews_avg_rating ? '★ '.number_format($listing->reviews_avg_rating, 1).' · ' : '' }}Mulai Rp{{ number_format($listing->price, 0, ',', '.') }}</p>
                </article>
            @empty
                <p>Belum ada layanan aktif.</p>
            @endforelse
        </div>
        {{ $listings->appends(request()->except('page'))->links('pagination::simple-bootstrap-5') }}
        <section class="market-panel">
            <h2>Ulasan terverifikasi</h2>
            @forelse ($reviews as $review)
                <article class="market-activity"><strong>★ {{ $review->rating }}/5</strong><p>{{ $review->body }}</p></article>
            @empty
                <p>Belum ada ulasan.</p>
            @endforelse
            {{ $reviews->appends(request()->except('reviews'))->links('pagination::simple-bootstrap-5') }}
        </section>
    </main>
@endsection
