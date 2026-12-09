@extends('layouts.app')

@section('title', $listing->title.' | KreatifHub')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">
    <link rel="stylesheet" href="{{ asset('css/listing-detail.css') }}">
@endsection

@section('content')
    <main class="market-wrap listing-detail">
        <nav class="market-breadcrumb" aria-label="Jejak navigasi">
            <a href="{{ route('products.index') }}">Layanan</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.index', ['category' => $listing->category]) }}">{{ $listing->category }}</a>
            @if ($listing->specialty)
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index', ['category' => $listing->category, 'specialty' => $listing->specialty]) }}">{{ $listing->specialty }}</a>
            @endif
        </nav>

        <header class="listing-heading">
            <p class="listing-eyebrow">{{ $listing->specialty ?: $listing->category }}</p>
            <h1>{{ $listing->title }}</h1>
            <div class="listing-meta">
                <a class="listing-creator" href="{{ route('users.show', $listing->freelancer) }}">
                    <span class="listing-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($listing->freelancer->name, 0, 1)) }}</span>
                    <strong>{{ $listing->freelancer->name }}</strong>
                </a>
                <a class="listing-rating" href="#ulasan">
                    @if ($reviews->total())
                        <span aria-hidden="true">★</span> <strong>{{ number_format($listing->reviews_avg_rating, 1) }}</strong> <span>({{ $reviews->total() }} ulasan)</span>
                    @else
                        Belum ada ulasan
                    @endif
                </a>
            </div>
        </header>

        <div class="listing-columns">
            <div class="listing-gallery">
                @if ($listing->image_url)
                    <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" fetchpriority="high">
                @else
                    <div class="listing-cover-placeholder">
                        <span>KREATIFHUB / LAYANAN KREATIF</span>
                        <strong>{{ $listing->specialty ?: $listing->category }}</strong>
                    </div>
                @endif
            </div>

            <aside class="listing-purchase" aria-labelledby="listing-price-title">
                <p class="listing-eyebrow" id="listing-price-title">Harga layanan</p>
                <p class="listing-price">Rp{{ number_format($listing->price, 0, ',', '.') }}</p>
                <dl class="listing-facts">
                    <div><dt>Estimasi pengerjaan</dt><dd>{{ $listing->delivery_days }} hari</dd></div>
                    <div><dt>Freelancer</dt><dd><a href="{{ route('users.show', $listing->freelancer) }}">{{ $listing->freelancer->name }}</a></dd></div>
                </dl>
                @if (auth()->check() && ! auth()->user()->hasRole('buyer'))
                    <p class="listing-purchase-note">Akun pembeli diperlukan untuk memesan.</p>
                @else
                    <a class="listing-order" href="{{ route('checkout.show', $listing) }}">Pesan Layanan <span aria-hidden="true">→</span></a>
                    <p class="listing-purchase-note">Tinjau pesananmu sebelum membayar lewat Midtrans.</p>
                @endif
            </aside>

            <div class="listing-information">
                <section class="listing-section" aria-labelledby="listing-description-title">
                    <p class="listing-eyebrow">Gambaran umum</p>
                    <h2 id="listing-description-title">Tentang layanan ini</h2>
                    <p class="listing-description">{{ $listing->description }}</p>
                </section>

                <section class="listing-section" aria-labelledby="listing-creator-title">
                    <h2 id="listing-creator-title">Kenali freelancernya</h2>
                    <div class="listing-profile">
                        <span class="listing-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($listing->freelancer->name, 0, 1)) }}</span>
                        <div><strong>{{ $listing->freelancer->name }}</strong><p>Freelancer di KreatifHub</p></div>
                        <a href="{{ route('users.show', $listing->freelancer) }}">Lihat profil <span aria-hidden="true">↗</span></a>
                    </div>
                </section>

                <section class="listing-section" id="ulasan" aria-labelledby="listing-review-title">
                    <p class="listing-eyebrow">Dari pembeli</p>
                    <h2 id="listing-review-title">Ulasan terverifikasi</h2>
                    @forelse ($reviews as $review)
                        <article class="listing-review">
                            <div><strong><span aria-hidden="true">★</span> {{ $review->rating }}/5</strong><time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->translatedFormat('j M Y') }}</time></div>
                            <p>{{ $review->body }}</p>
                        </article>
                    @empty
                        <p>Belum ada ulasan untuk layanan ini.</p>
                    @endforelse
                    {{ $reviews->fragment('ulasan')->links('pagination::simple-bootstrap-5') }}
                </section>
            </div>
        </div>
    </main>
@endsection
