<x-dashboard-shell
    role="seller"
    active="reviews"
    title="Reviews | Dasbor Kreator"
    cta-label="Buat layanan"
    cta-modal="seller-listing-modal"
    search-placeholder="Cari ulasan klien..."
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Seller / Kreator</p>
            <h1>Client Reviews</h1>
            <p class="kh-page-subtitle">Pantau kepuasan klien dan balas ulasan untuk membangun kepercayaan.</p>
        </div>
    </div>

    <section class="kh-card kh-reviews-summary">
        <div class="kh-rating-big">
            <strong>4.9</strong>
            <div style="color:#f59e0b;margin:8px 0 4px">★★★★★</div>
            <span style="font-size:12px;color:var(--kh-muted)">Berdasarkan 28 ulasan klien</span>
        </div>
        <div class="kh-rating-bars">
            @foreach ([
                ['star' => '5 ★', 'pct' => 86, 'count' => 24],
                ['star' => '4 ★', 'pct' => 11, 'count' => 3],
                ['star' => '3 ★', 'pct' => 3, 'count' => 1],
                ['star' => '2 ★', 'pct' => 0, 'count' => 0],
                ['star' => '1 ★', 'pct' => 0, 'count' => 0],
            ] as $row)
                <div class="kh-rating-bar-row">
                    <span>{{ $row['star'] }}</span>
                    <div class="kh-bar-track"><div class="kh-bar-fill" style="width:{{ $row['pct'] }}%"></div></div>
                    <span>{{ $row['count'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <div class="kh-filter-bar">
        <div class="kh-pill-group" data-kh-filter-group data-kh-filter-target="[data-seller-review]">
            <button type="button" class="kh-pill is-active" data-filter="all">Semua ulasan</button>
            <button type="button" class="kh-pill" data-filter="5">5 Bintang</button>
            <button type="button" class="kh-pill" data-filter="4">4 Bintang</button>
        </div>
    </div>

    <section class="kh-review-list">
        <article class="kh-review-card" data-seller-review data-category="5">
            <div class="kh-review-head">
                <div class="kh-review-author">
                    <div class="kh-msg-avatar">RW</div>
                    <div>
                        <strong>Rina Wijaya</strong>
                        <div style="font-size:12px;color:var(--kh-muted)">Brand Identity &amp; Logo Kit · 2 hari lalu</div>
                    </div>
                </div>
                <span class="kh-rating-inline"><i data-lucide="star"></i> 5.0</span>
            </div>
            <p class="kh-review-body">
                Sangat puas dengan hasil logo dan panduan warnanya. Komunikasi cepat dan revisi ditanggapi dengan baik.
            </p>
            <div class="kh-review-reply">
                <strong>Balasan kamu:</strong> Terima kasih kak Rina! Sukses selalu untuk peluncuran brand barunya.
            </div>
        </article>

        <article class="kh-review-card" data-seller-review data-category="4">
            <div class="kh-review-head">
                <div class="kh-review-author">
                    <div class="kh-msg-avatar">DP</div>
                    <div>
                        <strong>Dimas Pratama</strong>
                        <div style="font-size:12px;color:var(--kh-muted)">Social Media Visual Pack · 1 minggu lalu</div>
                    </div>
                </div>
                <span class="kh-rating-inline"><i data-lucide="star"></i> 4.5</span>
            </div>
            <p class="kh-review-body">
                Template feed Instagram sangat rapi dan mudah diedit ulang oleh tim kami.
            </p>
        </article>
    </section>

    @include('freelancer.partials.listing-modal')
</x-dashboard-shell>
