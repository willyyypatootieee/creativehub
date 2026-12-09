<x-dashboard-shell role="seller" active="listings" title="Layanan Saya" cta-label="Buat layanan" :cta-href="route('freelancer.listings.create')">
    <div class="kh-page-head"><div><h1>Layanan Saya</h1><p>Kelola layanan yang tampil di katalog KreatifHub.</p></div></div>
    @if (session('success')) <p role="status">{{ session('success') }}</p> @endif
    <section class="kh-card">
        @forelse ($listings as $listing)
            <div class="kh-card-header">
                <div><h2>{{ $listing->title }}</h2><p>{{ $listing->category }} · Rp{{ number_format($listing->price, 0, ',', '.') }} · {{ ['draft' => 'Draf', 'published' => 'Terbit', 'paused' => 'Dijeda'][$listing->status] }}</p></div>
                <a href="{{ route('freelancer.listings.edit', $listing) }}" class="kh-link">Edit</a>
            </div>
        @empty
            <p>Belum ada layanan. Buat layanan pertamamu untuk mulai berjualan.</p>
        @endforelse
        {{ $listings->links('pagination::simple-bootstrap-5') }}
    </section>
</x-dashboard-shell>
