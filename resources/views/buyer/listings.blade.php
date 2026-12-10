<x-dashboard-shell role="buyer" active="listings" title="Layanan Tersimpan" cta-label="Jelajahi layanan" :cta-href="route('products.index')">
    <div class="kh-page-head">
        <div><p class="kh-kicker">Daftar simpanan</p><h1>Layanan tersimpan</h1><p class="kh-page-subtitle">Temukan kembali layanan yang ingin kamu pertimbangkan.</p></div>
    </div>
    <div class="kh-listings-grid">
        @forelse ($listings as $listing)
            <article class="kh-listing-card">
                <div class="kh-listing-cover">
                    @if ($listing->image_url)<img src="{{ $listing->image_url }}" alt="{{ $listing->title }}">@else<i data-lucide="image"></i>@endif
                    <span class="kh-listing-cover-tag">{{ $listing->category }}</span>
                    <form method="POST" action="{{ route('buyer.listings.destroy', $listing) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="kh-listing-fav" aria-label="Hapus layanan tersimpan"><i data-lucide="trash-2"></i></button>
                    </form>
                </div>
                <div class="kh-listing-body">
                    <div class="kh-listing-title-row"><h3><a href="{{ route('products.show', $listing) }}">{{ $listing->title }}</a></h3></div>
                    <p class="kh-listing-sub">Oleh {{ $listing->freelancer->name }} · {{ $listing->delivery_days }} hari</p>
                    <div class="kh-listing-price-row">
                        <strong>Rp{{ number_format($listing->price, 0, ',', '.') }}</strong>
                        <a href="{{ route('checkout.show', $listing) }}" class="kh-btn kh-btn-primary kh-btn-sm">Pesan</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="kh-empty-state kh-empty-wide">
                <span><i data-lucide="bookmark"></i></span><h2>Belum ada layanan tersimpan</h2><p>Simpan layanan dari katalog untuk membandingkannya nanti.</p>
                <a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary">Jelajahi layanan</a>
            </div>
        @endforelse
    </div>
    <div class="kh-pagination">{{ $listings->links('pagination::simple-bootstrap-5') }}</div>
</x-dashboard-shell>
