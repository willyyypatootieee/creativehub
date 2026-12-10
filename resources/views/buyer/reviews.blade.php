<x-dashboard-shell role="buyer" active="reviews" title="Ulasan Saya" cta-label="Lihat pesanan" :cta-href="route('orders.index')">
    <div class="kh-page-head">
        <div><p class="kh-kicker">Pengalamanmu</p><h1>Ulasan saya</h1><p class="kh-page-subtitle">Ulasan yang kamu tulis untuk layanan yang telah selesai.</p></div>
    </div>
    <section class="kh-card kh-reviews-summary">
        <div class="kh-rating-big"><strong>{{ number_format($averageRating, 1) }}</strong><span>★ rata-rata dari {{ $reviewCount }} ulasan</span></div>
        <div class="kh-rating-bars">
            @foreach (range(5, 1) as $rating)
                @php($count = (int) ($ratingCounts[$rating] ?? 0))
                <div class="kh-rating-bar-row"><span>{{ $rating }} bintang</span><div class="kh-bar-track"><div class="kh-bar-fill" style="width: {{ $reviewCount ? ($count / $reviewCount) * 100 : 0 }}%"></div></div><span>{{ $count }}</span></div>
            @endforeach
        </div>
    </section>
    <div class="kh-review-list">
        @forelse ($reviews as $review)
            <article class="kh-review-card">
                <div class="kh-review-head">
                    <div><p class="kh-review-service"><a href="{{ route('orders.show', $review->order) }}">{{ $review->order->service_name }}</a></p><p class="kh-review-meta">Kreator: {{ $review->order->freelancer?->name ?? 'Kreator' }} · {{ $review->created_at->translatedFormat('j M Y') }}</p></div>
                    <span class="kh-review-rating">★ {{ $review->rating }}/5</span>
                </div>
                <p class="kh-review-body">{{ $review->body }}</p>
                <a href="{{ route('orders.show', $review->order) }}" class="kh-link">Lihat pesanan →</a>
            </article>
        @empty
            <div class="kh-empty-state kh-empty-wide"><span><i data-lucide="star"></i></span><h2>Belum ada ulasan</h2><p>Selesaikan pesanan untuk menulis ulasan pertamamu.</p><a href="{{ route('orders.index') }}" class="kh-btn kh-btn-primary">Lihat pesanan</a></div>
        @endforelse
    </div>
    <div class="kh-pagination">{{ $reviews->links('pagination::simple-bootstrap-5') }}</div>
</x-dashboard-shell>
