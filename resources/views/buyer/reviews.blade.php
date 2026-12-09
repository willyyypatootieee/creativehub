<x-dashboard-shell role="buyer" active="reviews" title="Ulasan Saya" cta-label="Lihat pesanan" :cta-href="route('orders.index')">
    <div class="kh-page-head"><div><h1>Ulasan saya</h1><p>Buka pesanan yang selesai untuk menulis ulasan baru.</p></div></div>
    <section class="kh-card">
        @forelse ($reviews as $review)
            <article><h2><a class="kh-link" href="{{ route('orders.show', $review->order) }}">{{ $review->order->service_name }}</a></h2><p><strong>★ {{ $review->rating }}/5</strong> · {{ $review->body }}</p></article>
        @empty
            <p>Belum ada ulasan.</p>
        @endforelse
        {{ $reviews->links('pagination::simple-bootstrap-5') }}
    </section>
</x-dashboard-shell>
