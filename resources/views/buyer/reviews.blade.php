<x-dashboard-shell
    role="buyer"
    active="reviews"
    title="Reviews | KreatifHub"
    cta-label="Tulis ulasan"
    cta-modal="buyer-review-modal"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Pembeli</p>
            <h1>Reviews</h1>
            <p class="kh-page-subtitle">Ulasan yang telah kamu berikan untuk membantu komunitas memilih kreator terbaik.</p>
        </div>
    </div>

    <section class="kh-card kh-reviews-summary">
        <div class="kh-rating-big">
            <strong>4.8</strong>
            <div style="color:#f59e0b;margin:8px 0 4px">★★★★★</div>
            <span style="font-size:12px;color:var(--kh-muted)">Rata-rata rating yang diberikan</span>
        </div>
        <div class="kh-rating-bars">
            @foreach ([
                ['star' => '5 ★', 'pct' => 80, 'count' => 8],
                ['star' => '4 ★', 'pct' => 20, 'count' => 2],
                ['star' => '3 ★', 'pct' => 0, 'count' => 0],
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
        <div class="kh-pill-group" data-kh-filter-group data-kh-filter-target="[data-review-item]">
            <button type="button" class="kh-pill is-active" data-filter="all">Semua ulasan</button>
            <button type="button" class="kh-pill" data-filter="5">5 Bintang</button>
            <button type="button" class="kh-pill" data-filter="4">4 Bintang</button>
        </div>
    </div>

    <section class="kh-review-list">
        <article class="kh-review-card" data-review-item data-category="5">
            <div class="kh-review-head">
                <div class="kh-review-author">
                    <div class="kh-msg-avatar">CS</div>
                    <div>
                        <strong>Creative Studio</strong>
                        <div style="font-size:12px;color:var(--kh-muted)">Brand Identity &amp; Logo Kit · 12 Nov 2026</div>
                    </div>
                </div>
                <span class="kh-rating-inline"><i data-lucide="star"></i> 5.0</span>
            </div>
            <p class="kh-review-body">
                Hasil desain sangat rapi, komunikatif selama revisi, dan pengiriman file final tepat waktu.
            </p>
            <div class="kh-review-reply">
                <strong>Balasan kreator:</strong> Terima kasih banyak! Senang bisa berkolaborasi untuk brand Anda.
            </div>
        </article>

        <article class="kh-review-card" data-review-item data-category="4">
            <div class="kh-review-head">
                <div class="kh-review-author">
                    <div class="kh-msg-avatar">MC</div>
                    <div>
                        <strong>Motion Creator</strong>
                        <div style="font-size:12px;color:var(--kh-muted)">Reels &amp; Motion Video Edit · 5 Nov 2026</div>
                    </div>
                </div>
                <span class="kh-rating-inline"><i data-lucide="star"></i> 4.5</span>
            </div>
            <p class="kh-review-body">
                Animasi transisi sangat halus dan sesuai referensi musik yang kami kirimkan.
            </p>
        </article>
    </section>

    <div class="kh-modal" id="buyer-review-modal" role="dialog" aria-modal="true" aria-labelledby="buyer-review-title">
        <div class="kh-modal-dialog">
            <div class="kh-card-header">
                <h2 class="kh-card-title" id="buyer-review-title">Tulis Ulasan Baru</h2>
                <button type="button" class="kh-icon-btn" data-kh-close-modal aria-label="Tutup">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <form class="kh-form-grid" data-kh-demo-form="Ulasan kamu berhasil dikirim!">
                <div class="kh-field is-full">
                    <label for="rev-service">Layanan / Kreator</label>
                    <select id="rev-service">
                        <option>UI/UX Landing Page Design — Nadia Studio</option>
                        <option>Brand Identity &amp; Logo Kit — Creative Studio</option>
                    </select>
                </div>
                <div class="kh-field is-full">
                    <label for="rev-rating">Rating</label>
                    <select id="rev-rating">
                        <option value="5">★★★★★ (5 - Sangat Puas)</option>
                        <option value="4">★★★★☆ (4 - Puas)</option>
                        <option value="3">★★★☆☆ (3 - Cukup)</option>
                    </select>
                </div>
                <div class="kh-field is-full">
                    <label for="rev-comment">Ulasan</label>
                    <textarea id="rev-comment" rows="4" placeholder="Ceritakan pengalamanmu bekerja sama dengan kreator..." required></textarea>
                </div>
                <div class="kh-field is-full" style="flex-direction:row;justify-content:flex-end;gap:10px">
                    <button type="button" class="kh-btn kh-btn-outline" data-kh-close-modal>Batal</button>
                    <button type="submit" class="kh-btn kh-btn-primary">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-shell>
