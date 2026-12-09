<x-dashboard-shell role="seller" active="reviews" title="Ulasan Kreator" cta-label="Buat layanan" :cta-href="route('freelancer.listings.create')">
    <div class="kh-page-head"><div><h1>Ulasan dari pembeli</h1><p>Ulasan terverifikasi dari pesanan yang selesai.</p></div></div>
    <section class="kh-card">
        @forelse ($reviews as $review)
            <article><h2><a class="kh-link" href="{{ route('orders.show', $review->order) }}">{{ $review->order->service_name }}</a></h2><p><strong>★ {{ $review->rating }}/5</strong> · {{ $review->body }}</p></article>
        @empty
            <p>Belum ada ulasan.</p>
        @endforelse
        {{ $reviews->links('pagination::simple-bootstrap-5') }}
    </section>
</x-dashboard-shell>
