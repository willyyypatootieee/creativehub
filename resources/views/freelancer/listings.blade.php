<x-dashboard-shell
    role="seller"
    active="listings"
    title="My Listings | Dasbor Kreator"
    cta-label="Buat layanan"
    cta-modal="seller-listing-modal"
    search-placeholder="Cari layanan milikmu..."
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Seller / Kreator</p>
            <h1>My Listings</h1>
            <p class="kh-page-subtitle">Kelola katalog layanan kreatif, harga paket, dan status publikasi.</p>
        </div>
    </div>

    <div class="kh-filter-bar">
        <div class="kh-pill-group" data-kh-filter-group data-kh-filter-target="[data-seller-listing]">
            <button type="button" class="kh-pill is-active" data-filter="all">Semua (4)</button>
            <button type="button" class="kh-pill" data-filter="active">Aktif (2)</button>
            <button type="button" class="kh-pill" data-filter="draft">Draft (1)</button>
            <button type="button" class="kh-pill" data-filter="paused">Dijeda (1)</button>
        </div>
    </div>

    <section class="kh-listings-grid">
        @foreach ([
            ['title' => 'Brand Identity & Logo Kit', 'cat' => 'Graphic Design', 'status' => 'Aktif', 'badge' => 'is-active', 'filter' => 'active', 'rating' => '4.9 (18)', 'price' => 'Rp450.000', 'orders' => '18 pesanan'],
            ['title' => 'UI/UX Landing Page Design', 'cat' => 'UI/UX Design', 'status' => 'Aktif', 'badge' => 'is-active', 'filter' => 'active', 'rating' => '5.0 (7)', 'price' => 'Rp650.000', 'orders' => '7 pesanan'],
            ['title' => 'Social Media Visual Pack', 'cat' => 'Graphic Design', 'status' => 'Draft', 'badge' => 'is-draft', 'filter' => 'draft', 'rating' => '4.8 (3)', 'price' => 'Rp250.000', 'orders' => '3 pesanan'],
            ['title' => 'Pitch Deck Presentation', 'cat' => 'Presentation', 'status' => 'Dijeda', 'badge' => 'is-paused', 'filter' => 'paused', 'rating' => '4.7 (5)', 'price' => 'Rp350.000', 'orders' => '5 pesanan'],
        ] as $item)
            <article class="kh-listing-card" data-seller-listing data-category="{{ $item['filter'] }}">
                <div class="kh-listing-cover">
                    <span class="kh-listing-cover-tag">{{ $item['cat'] }}</span>
                    <i data-lucide="layers-3" style="width:36px;height:36px"></i>
                </div>
                <div class="kh-listing-body">
                    <div class="kh-listing-title-row">
                        <h3>{{ $item['title'] }}</h3>
                        <span class="kh-badge {{ $item['badge'] }}">{{ $item['status'] }}</span>
                    </div>
                    <p class="kh-listing-sub">{{ $item['orders'] }} · Rating {{ $item['rating'] }}</p>
                    <div class="kh-listing-price-row">
                        <strong>{{ $item['price'] }}</strong>
                        <button type="button" class="kh-btn kh-btn-outline kh-btn-sm" data-kh-open-modal="seller-listing-modal">
                            Edit
                        </button>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    @include('freelancer.partials.listing-modal')
</x-dashboard-shell>
