<x-dashboard-shell role="seller" active="listings" title="Layanan Saya" cta-label="Buat layanan" :cta-href="route('freelancer.listings.create')">
    <div class="kh-page-head">
        <div><p class="kh-kicker">Katalog kreator</p><h1>Layanan Saya</h1><p class="kh-page-subtitle">Kelola harga, status, dan detail layanan yang tampil di KreatifHub.</p></div>
    </div>
    @if (session('success')) <p class="kh-status-message" role="status">{{ session('success') }}</p> @endif
    <div class="kh-listings-grid">
        @forelse ($listings as $listing)
            @php
                $statusLabels = ['draft' => 'Draf', 'published' => 'Terbit', 'paused' => 'Dijeda'];
                $statusClass = match ($listing->status) { 'published' => 'is-paid', 'paused' => 'is-failed', default => 'is-pending' };
            @endphp
            <article class="kh-listing-card">
                <div class="kh-listing-cover">
                    @if ($listing->image_url)<img src="{{ $listing->image_url }}" alt="{{ $listing->title }}">@else<i data-lucide="image"></i>@endif
                    <span class="kh-listing-cover-tag">{{ $listing->category }}</span>
                </div>
                <div class="kh-listing-body">
                    <div class="kh-listing-title-row"><h3>{{ $listing->title }}</h3><span class="kh-badge {{ $statusClass }}">{{ $statusLabels[$listing->status] }}</span></div>
                    <p class="kh-listing-sub">{{ $listing->delivery_days }} hari pengerjaan · {{ $listing->specialty ?: 'Layanan kreatif' }}</p>
                    <div class="kh-listing-price-row">
                        <strong>Rp{{ number_format($listing->price, 0, ',', '.') }}</strong>
                        <div class="kh-inline-actions">
                            @if ($listing->status === 'published')<a href="{{ route('products.show', $listing) }}" class="kh-link">Lihat</a>@endif
                            <a href="{{ route('freelancer.listings.edit', $listing) }}" class="kh-btn kh-btn-outline kh-btn-sm">Edit</a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="kh-empty-state kh-empty-wide">
                <span><i data-lucide="layers-3"></i></span><h2>Belum ada layanan</h2><p>Buat layanan pertamamu untuk mulai berjualan.</p>
                <a href="{{ route('freelancer.listings.create') }}" class="kh-btn kh-btn-primary">Buat layanan</a>
            </div>
        @endforelse
    </div>
    <div class="kh-pagination">{{ $listings->links('pagination::simple-bootstrap-5') }}</div>
</x-dashboard-shell>
