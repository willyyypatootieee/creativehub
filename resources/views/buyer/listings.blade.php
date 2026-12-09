<x-dashboard-shell role="buyer" active="listings" title="Layanan Tersimpan" cta-label="Jelajahi layanan" :cta-href="route('products.index')">
    <div class="kh-page-head"><div><h1>Layanan tersimpan</h1><p>Temukan kembali layanan yang ingin kamu pertimbangkan.</p></div></div>
    <section class="kh-card">
        @forelse ($listings as $listing)
            <div class="kh-card-header">
                <div><h2><a class="kh-link" href="{{ route('products.show', $listing) }}">{{ $listing->title }}</a></h2><p>{{ $listing->freelancer->name }} · Rp{{ number_format($listing->price, 0, ',', '.') }}</p></div>
                <form method="POST" action="{{ route('buyer.listings.destroy', $listing) }}">@csrf @method('DELETE')<button type="submit" class="kh-btn">Hapus</button></form>
            </div>
        @empty
            <p>Belum ada layanan tersimpan.</p>
        @endforelse
        {{ $listings->links('pagination::simple-bootstrap-5') }}
    </section>
</x-dashboard-shell>
