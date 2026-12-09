<x-dashboard-shell
    role="buyer"
    active="dashboard"
    title="Dashboard Pembeli | KreatifHub"
    cta-label="Jelajahi layanan"
    :cta-href="route('products.index')"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Pembeli</p>
            <h1>Dashboard</h1>
            <p class="kh-page-subtitle">Pantau pesanan, jadwal proyek, dan pesan kreator dalam satu tempat.</p>
        </div>
    </div>

    <section class="kh-stats-grid" aria-label="Ringkasan statistik pembeli">
        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-purple"><i data-lucide="shopping-bag"></i></div>
                <div>
                    <span class="kh-stat-label">Total pesanan</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">{{ $totalOrders }}</h2>
                <span class="kh-trend is-up"><i data-lucide="arrow-up-right" style="width:14px;height:14px"></i> Aktif</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-amber"><i data-lucide="clock-3"></i></div>
                <div>
                    <span class="kh-stat-label">Menunggu bayar</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">{{ $pendingOrders }}</h2>
                <span class="kh-trend is-up">Perlu konfirmasi</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-green"><i data-lucide="circle-check"></i></div>
                <div>
                    <span class="kh-stat-label">Pembayaran sukses</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">{{ $paidOrders }}</h2>
                <span class="kh-trend is-up">+12%</span>
            </div>
        </article>

        <article class="kh-stat-card">
            <div class="kh-stat-top">
                <div class="kh-stat-icon is-red"><i data-lucide="x-circle"></i></div>
                <div>
                    <span class="kh-stat-label">Gagal / kedaluwarsa</span>
                    <span class="kh-stat-period">Bulan ini</span>
                </div>
            </div>
            <div class="kh-stat-bottom">
                <h2 class="kh-stat-value">{{ $failedOrders }}</h2>
                <span class="kh-trend is-down">Midtrans</span>
            </div>
        </article>
    </section>

    <section class="kh-dashboard-grid">
        <div class="kh-dashboard-col">
            <article class="kh-card">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Pesanan terbaru &amp; jadwal proyek</h2>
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
                    @forelse ($orders->take(5) as $order)
                        @php
                            $paymentStatus = match ($order->payment_status) {
                                'paid' => ['label' => 'Sukses', 'class' => 'is-paid'],
                                'failed' => ['label' => 'Kedaluwarsa / gagal', 'class' => 'is-failed'],
                                'refunded' => ['label' => 'Dana dikembalikan', 'class' => 'is-failed'],
                                default => ['label' => 'Menunggu pembayaran', 'class' => 'is-pending'],
                            };
                        @endphp
                        <article class="kh-booking-item">
                            <div class="kh-booking-thumb">
                                <i data-lucide="sparkles" style="width:28px;height:28px"></i>
                            </div>
                            <div class="kh-booking-info">
                                <span class="kh-booking-sub">{{ $order->order_number }} · {{ $order->created_at->format('d M Y, H:i') }}</span>
                                <h3>{{ $order->service_name }}</h3>
                                <p class="kh-booking-meta">Status pembayaran diperbarui otomatis melalui Midtrans</p>
                                <div class="kh-booking-footer">
                                    <strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong>
                                    <span class="kh-badge {{ $paymentStatus['class'] }}">{{ $paymentStatus['label'] }}</span>
                                    <a href="{{ route('orders.show', $order) }}" class="kh-link">Detail pesanan</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="kh-booking-item">
                            <div class="kh-booking-thumb">
                                <i data-lucide="receipt-text" style="width:28px;height:28px"></i>
                            </div>
                            <div class="kh-booking-info">
                                <h3>Belum ada pesanan</h3>
                                <p class="kh-booking-meta">Pesanan layanan kreatif yang kamu buat akan muncul di sini.</p>
                                <a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary kh-btn-sm">Jelajahi layanan</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </article>
        </div>

        <div class="kh-dashboard-col">
            <article class="kh-card kh-promo-card">
                <div class="kh-promo-illustration">
                    <i data-lucide="palette"></i>
                </div>
                <h3>Temukan kreator yang tepat</h3>
                <p>Jelajahi ratusan desainer, editor video, dan developer terkurasi untuk proyekmu berikutnya.</p>
                <a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary" style="width:100%">
                    Jelajahi layanan
                </a>
            </article>

            <article class="kh-card">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Pesan pesanan</h2>
                    <a href="{{ route('buyer.messages') }}" class="kh-link">Buka pesan</a>
                </div>
                <p>Diskusikan brief, lihat kiriman, dan minta revisi dari ruang kerja pesanan.</p>
            </article>
        </div>
    </section>

    <section class="kh-card">
        <div class="kh-card-header">
            <h2 class="kh-card-title">Layanan tersimpan</h2>
            <a href="{{ route('buyer.listings') }}" class="kh-link">Lihat semua</a>
        </div>
        <div class="kh-listings-grid">
            @forelse ($savedListings as $listing)
                <article class="kh-listing-card">
                    <div class="kh-listing-cover">
                        <span class="kh-listing-cover-tag">{{ $listing->category }}</span>
                        <i data-lucide="layers" style="width:36px;height:36px"></i>
                    </div>
                    <div class="kh-listing-body">
                        <div class="kh-listing-title-row">
                            <h3>{{ $listing->title }}</h3>
                        </div>
                        <p class="kh-listing-sub">Oleh {{ $listing->freelancer->name }}</p>
                        <div class="kh-listing-price-row">
                            <strong>Mulai Rp{{ number_format($listing->price, 0, ',', '.') }}</strong>
                            <a href="{{ route('products.show', $listing) }}" class="kh-link">Lihat layanan</a>
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada layanan tersimpan.</p>
            @endforelse
        </div>
    </section>
</x-dashboard-shell>
