<x-dashboard-shell
    role="buyer"
    active="listings"
    title="Listings &amp; Wishlist | KreatifHub"
    cta-label="Jelajahi layanan"
    :cta-href="route('products.index')"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Pembeli</p>
            <h1>Listings &amp; Wishlist</h1>
            <p class="kh-page-subtitle">Layanan favorit yang kamu simpan dan siap dipesan kapan saja.</p>
        </div>
    </div>

    <div class="kh-filter-bar">
        <div class="kh-pill-group" data-kh-filter-group data-kh-filter-target="[data-listing-item]">
            <button type="button" class="kh-pill is-active" data-filter="all">Semua</button>
            <button type="button" class="kh-pill" data-filter="design">Design</button>
            <button type="button" class="kh-pill" data-filter="video">Video &amp; Motion</button>
            <button type="button" class="kh-pill" data-filter="dev">Web &amp; UI/UX</button>
        </div>
    </div>

    <section class="kh-listings-grid">
        @foreach ([
            ['title' => 'Brand Identity & Logo Kit', 'cat' => 'Design', 'filter' => 'design', 'creator' => 'Creative Studio', 'rating' => '4.9 (85)', 'price' => 'Rp450.000', 'delivery' => '3 hari kerja'],
            ['title' => 'UI/UX Landing Page Design', 'cat' => 'Web & UI/UX', 'filter' => 'dev', 'creator' => 'Nadia Studio', 'rating' => '4.9 (62)', 'price' => 'Rp650.000', 'delivery' => '5 hari kerja'],
            ['title' => 'Reels & Motion Video Edit', 'cat' => 'Video & Motion', 'filter' => 'video', 'creator' => 'Motion Creator', 'rating' => '4.8 (41)', 'price' => 'Rp320.000', 'delivery' => '2 hari kerja'],
            ['title' => 'Social Media Visual Pack', 'cat' => 'Design', 'filter' => 'design', 'creator' => 'Raka Visual', 'rating' => '4.7 (29)', 'price' => 'Rp200.000', 'delivery' => '2 hari kerja'],
            ['title' => 'Company Profile Video', 'cat' => 'Video & Motion', 'filter' => 'video', 'creator' => 'FrameLab ID', 'rating' => '5.0 (18)', 'price' => 'Rp950.000', 'delivery' => '7 hari kerja'],
            ['title' => 'Laravel & Tailwind Landing', 'cat' => 'Web & UI/UX', 'filter' => 'dev', 'creator' => 'DevCraft', 'rating' => '4.9 (34)', 'price' => 'Rp1.200.000', 'delivery' => '7 hari kerja'],
        ] as $item)
            <article class="kh-listing-card" data-listing-item data-category="{{ $item['filter'] }}">
                <div class="kh-listing-cover">
                    <span class="kh-listing-cover-tag">{{ $item['cat'] }}</span>
                    <button type="button" class="kh-listing-fav" aria-label="Hapus dari favorit">
                        <i data-lucide="heart" style="width:16px;height:16px;fill:currentColor"></i>
                    </button>
                    <i data-lucide="sparkles" style="width:36px;height:36px"></i>
                </div>
                <div class="kh-listing-body">
                    <div class="kh-listing-title-row">
                        <h3>{{ $item['title'] }}</h3>
                        <span class="kh-rating-inline"><i data-lucide="star"></i> {{ $item['rating'] }}</span>
                    </div>
                    <p class="kh-listing-sub">Oleh {{ $item['creator'] }} · Estimasi {{ $item['delivery'] }}</p>
                    <div class="kh-listing-price-row">
                        <strong>{{ $item['price'] }}</strong>
                        <a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary kh-btn-sm">Pesan</a>
                    </div>
                </div>
            </article>
        @endforeach
    </section>
</x-dashboard-shell>
