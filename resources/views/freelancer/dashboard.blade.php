<x-dashboard-shell
    role="seller"
    active="dashboard"
    title="Dashboard Kreator | KreatifHub"
    cta-label="Buat layanan"
    cta-modal="seller-listing-modal"
    search-placeholder="Cari pesanan, klien, atau layanan..."
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Seller / Kreator</p>
            <h1>Selamat datang, {{ str(auth()->user()->name)->before(' ') }}</h1>
            <p class="kh-page-subtitle">Kelola layanan, pesanan klien, dan performa tokomu dari satu tempat.</p>
        </div>
    </div>

    <section class="kh-stats-grid" aria-label="Ringkasan performa kreator">
        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-purple"><i data-lucide="layers-3"></i></div>
                <div>
                    <span class="kh-stat-label">Layanan aktif</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">4</h2>
                <span class="kh-trend is-up">+1 baru</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-amber"><i data-lucide="clipboard-list"></i></div>
                <div>
                    <span class="kh-stat-label">Menunggu konfirmasi</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">2</h2>
                <span class="kh-trend is-up">Perlu tinjau</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-green"><i data-lucide="wallet"></i></div>
                <div>
                    <span class="kh-stat-label">Pendapatan bersih</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">Rp2.4jt</h2>
                <span class="kh-trend is-up">+18%</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-purple"><i data-lucide="star"></i></div>
                <div>
                    <span class="kh-stat-label">Rating kreator</span>
                    <span class="kh-stat-period">Total ulasan</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">4.9</h2>
                <span class="kh-trend is-up">28 ulasan</span>
            </div>
        </article>
    </section>

    <section class="kh-dashboard-grid">
        <div class="kh-dashboard-col">
            <article class="kh-card">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Jadwal &amp; pesanan aktif</h2>
                    <a href="{{ route('freelancer.listings') }}" class="kh-link">Kelola layanan</a>
                </div>

                <div class="kh-calendar" data-kh-calendar>
                    <div class="kh-calendar-head">
                        <button type="button" class="kh-calendar-nav" data-cal-prev aria-label="Bulan sebelumnya">
                            <i data-lucide="chevron-left" style="width:16px;height:16px"></i>
                        </button>
                        <strong data-cal-title>Desember 2026</strong>
                        <button type="button" class="kh-calendar-nav" data-cal-next aria-label="Bulan berikutnya">
                            <i data-lucide="chevron-right" style="width:16px;height:16px"></i>
                        </button>
                    </div>
                    <div class="kh-calendar-weekdays">
                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                    </div>
                    <div class="kh-calendar-days" data-cal-days></div>
                </div>

                <div class="kh-booking-list">
                    <article class="kh-booking-item">
                        <div class="kh-booking-thumb">
                            <i data-lucide="pen-tool" style="width:28px;height:28px"></i>
                        </div>
                        <div class="kh-booking-info">
                            <span class="kh-booking-sub">ORD-2026-104 · Klien: Rina Wijaya</span>
                            <h3>Brand Identity &amp; Logo Kit</h3>
                            <p class="kh-booking-meta">Tenggat pengiriman: 14 Des 2026 · 2x revisi tersisa</p>
                            <div class="kh-booking-footer">
                                <strong>Rp450.000</strong>
                                <span class="kh-badge is-paid">Lunas · Dikerjakan</span>
                            </div>
                        </div>
                    </article>

                    <article class="kh-booking-item">
                        <div class="kh-booking-thumb">
                            <i data-lucide="layout" style="width:28px;height:28px"></i>
                        </div>
                        <div class="kh-booking-info">
                            <span class="kh-booking-sub">ORD-2026-105 · Klien: PT Sinar Digital</span>
                            <h3>UI/UX Landing Page Design</h3>
                            <p class="kh-booking-meta">Menunggu konfirmasi brief dari seller</p>
                            <div class="kh-booking-footer">
                                <strong>Rp650.000</strong>
                                <span class="kh-badge is-pending">Menunggu konfirmasi</span>
                            </div>
                        </div>
                    </article>
                </div>
            </article>

            <article class="kh-card">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Performa 7 hari terakhir</h2>
                    <span class="kh-badge is-paid">Midtrans Verified</span>
                </div>
                <canvas id="freelancer-chart" height="110" aria-label="Grafik aktivitas kreator"></canvas>
            </article>
        </div>

        <div class="kh-dashboard-col">
            <article class="kh-card kh-promo-card">
                <div class="kh-promo-illustration">
                    <i data-lucide="rocket"></i>
                </div>
                <h3>Tingkatkan visibilitas etalase</h3>
                <p>Lengkapi portofolio dan tambahkan paket harga berjenjang agar klien lebih cepat memesan.</p>
                <button type="button" class="kh-btn kh-btn-primary" style="width:100%" data-kh-open-modal="seller-listing-modal">
                    Buat layanan baru
                </button>
            </article>

            <article class="kh-card">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Messages</h2>
                    <a href="{{ route('freelancer.messages') }}" class="kh-link">View all</a>
                </div>
                <div class="kh-mini-messages">
                    <a href="{{ route('freelancer.messages') }}" class="kh-mini-msg">
                        <div class="kh-msg-avatar">RW<span class="kh-unread-dot"></span></div>
                        <div class="kh-mini-msg-body">
                            <strong>Rina Wijaya</strong>
                            <p>Apakah bisa kirimkan versi monokrom juga?</p>
                        </div>
                        <span class="kh-mini-msg-time">09:24</span>
                    </a>
                    <a href="{{ route('freelancer.messages') }}" class="kh-mini-msg">
                        <div class="kh-msg-avatar">SD<span class="kh-unread-dot"></span></div>
                        <div class="kh-mini-msg-body">
                            <strong>PT Sinar Digital</strong>
                            <p>Brief landing page sudah kami lampirkan.</p>
                        </div>
                        <span class="kh-mini-msg-time">Kemarin</span>
                    </a>
                    <a href="{{ route('freelancer.messages') }}" class="kh-mini-msg">
                        <div class="kh-msg-avatar">DM</div>
                        <div class="kh-mini-msg-body">
                            <strong>Dimas Pratama</strong>
                            <p>Terima kasih, desainnya sudah kami pakai!</p>
                        </div>
                        <span class="kh-mini-msg-time">3 hari lalu</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <section class="kh-card">
        <div class="kh-card-header">
            <h2 class="kh-card-title">Your listings</h2>
            <a href="{{ route('freelancer.listings') }}" class="kh-link">View all</a>
        </div>
        <div class="kh-listings-grid">
            @foreach ([
                ['title' => 'Brand Identity & Logo Kit', 'cat' => 'Graphic Design', 'status' => 'Aktif', 'rating' => '4.9 (18)', 'price' => 'Rp450.000'],
                ['title' => 'UI/UX Landing Page Design', 'cat' => 'UI/UX Design', 'status' => 'Aktif', 'rating' => '5.0 (7)', 'price' => 'Rp650.000'],
                ['title' => 'Social Media Visual Pack', 'cat' => 'Graphic Design', 'status' => 'Draft', 'rating' => '4.8 (3)', 'price' => 'Rp250.000'],
            ] as $item)
                <article class="kh-listing-card">
                    <div class="kh-listing-cover">
                        <span class="kh-listing-cover-tag">{{ $item['cat'] }}</span>
                        <i data-lucide="layers-3" style="width:36px;height:36px"></i>
                    </div>
                    <div class="kh-listing-body">
                        <div class="kh-listing-title-row">
                            <h3>{{ $item['title'] }}</h3>
                            <span class="kh-rating-inline"><i data-lucide="star"></i> {{ $item['rating'] }}</span>
                        </div>
                        <p class="kh-listing-sub">Status: {{ $item['status'] }}</p>
                        <div class="kh-listing-price-row">
                            <strong>{{ $item['price'] }}</strong>
                            <a href="{{ route('freelancer.listings') }}" class="kh-link">Edit</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    @include('freelancer.partials.listing-modal')

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById('freelancer-chart');
                if (!canvas || typeof Chart === 'undefined') return;
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                        datasets: [{
                            data: [250000, 450000, 300000, 650000, 400000, 550000, 800000],
                            borderColor: '#7560a8',
                            backgroundColor: 'rgba(117, 96, 168, 0.12)',
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                        }],
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true },
                            x: { grid: { display: false } },
                        },
                    },
                });
            });
        </script>
    @endpush
</x-dashboard-shell>
