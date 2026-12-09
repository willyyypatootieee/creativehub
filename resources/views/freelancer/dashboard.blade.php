<<<<<<< HEAD
@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/freelancer.css') }}">
@endsection

@section('content')
    <div class="creator-dashboard">
        <aside class="creator-sidebar">
            <a href="{{ route('home') }}" class="creator-logo">Kreatif<span>Hub.</span></a>

            <div class="creator-profile">
                <div class="creator-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Kreator lepas</span>
                </div>
            </div>

            <nav class="creator-navigation" aria-label="Navigasi dasbor kreator">
                <a href="#ringkasan" class="is-active"><i data-lucide="layout-dashboard"></i> Ringkasan</a>
                <a href="{{ route('freelancer.services.index') }}">
    <i data-lucide="layers-3"></i> Layanan saya
</a>
                <a href="#pesanan"><i data-lucide="shopping-bag"></i> Pesanan <span>0</span></a>
                <a href="#pesan"><i data-lucide="message-circle"></i> Pesan</a>
                <a href="#analitik"><i data-lucide="chart-no-axes-combined"></i> Analitik</a>
            </nav>

            <div class="creator-sidebar-bottom">
                <a href="#pengaturan"><i data-lucide="settings-2"></i> Pengaturan</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"><i data-lucide="log-out"></i> Keluar</button>
                </form>
            </div>
        </aside>

        <main class="creator-main" id="ringkasan">
            <header class="creator-header">
                <div>
                    <p class="creator-kicker">DASBOR KREATOR</p>
                    <h1>Selamat datang, {{ str(auth()->user()->name)->before(' ') }}.</h1>
                    <p>Bangun etalase kreatifmu dan mulailah menerima proyek yang tepat.</p>
                </div>
                <a href="{{ route('freelancer.services.create') }}" class="creator-primary-action"><i data-lucide="plus"></i> Buat layanan</a>
            </header>

            <section class="creator-stats" aria-label="Ringkasan performa">
                <article>
                    <div class="creator-stat-icon icon-violet"><i data-lucide="layers-3"></i></div>
                    <span>Layanan aktif</span>
                    <strong>0</strong>
                    <small>Siap ditemukan klien</small>
                </article>
                <article>
                    <div class="creator-stat-icon icon-orange"><i data-lucide="clipboard-list"></i></div>
                    <span>Menunggu konfirmasi</span>
                    <strong>0</strong>
                    <small>Pesanan lunas yang perlu ditinjau</small>
                </article>
                <article>
                    <div class="creator-stat-icon icon-green"><i data-lucide="wallet"></i></div>
                    <span>Pesanan sukses</span>
                    <strong>Rp0</strong>
                    <small>Siap diproses untuk pencairan</small>
                </article>
            </section>

            <section class="creator-order-workflow" id="pesanan" aria-labelledby="order-workflow-title">
                <header>
                    <div>
                        <p class="creator-kicker">ALUR PESANAN</p>
                        <h2 id="order-workflow-title">Kelola pesanan dengan jelas</h2>
                        <p>Pesanan akan masuk setelah pembayaran pembeli berhasil dikonfirmasi.</p>
                    </div>
                    <span class="creator-workflow-note"><i data-lucide="shield-check"></i> Pembayaran diverifikasi Midtrans</span>
                </header>

                <div class="creator-workflow-grid">
                    <article class="workflow-card is-waiting">
                        <div class="workflow-icon"><i data-lucide="badge-check"></i></div>
                        <span>MENUNGGU KONFIRMASI</span>
                        <strong>0</strong>
                        <p>Terima atau diskusikan detail pesanan baru sebelum mulai bekerja.</p>
                    </article>
                    <article class="workflow-card is-refund">
                        <div class="workflow-icon"><i data-lucide="rotate-ccw"></i></div>
                        <span>REFUND</span>
                        <strong>0</strong>
                        <p>Permintaan refund akan muncul di sini untuk ditinjau bersama admin.</p>
                    </article>
                    <article class="workflow-card is-success">
                        <div class="workflow-icon"><i data-lucide="circle-check-big"></i></div>
                        <span>SUKSES</span>
                        <strong>0</strong>
                        <p>Pesanan selesai dan pembayaran yang memenuhi syarat untuk pencairan.</p>
                    </article>
                </div>

                <div class="creator-order-empty">
                    <i data-lucide="inbox"></i>
                    <div><h3>Belum ada pesanan untuk ditindaklanjuti</h3><p>Bagikan layananmu agar klien dapat menemukan dan memesan karyamu.</p></div>
                    <a href="#layanan">Buat layanan</a>
                </div>
            </section>

            <section class="creator-content-grid">
                <article class="creator-chart-card" id="analitik">
                    <header>
                        <div>
                            <p class="creator-kicker">PERFORMA 7 HARI</p>
                            <h2>Aktivitas tokomu</h2>
                        </div>
                        <button type="button">7 hari terakhir <i data-lucide="chevron-down"></i></button>
                    </header>
                    <div class="creator-chart-summary">
                        <div><span>Penghasilan</span><strong>Rp0</strong></div>
                        <div><span>Pesanan</span><strong>0</strong></div>
                    </div>
                    <canvas id="freelancer-chart" aria-label="Grafik aktivitas kreator tujuh hari terakhir"></canvas>
                </article>

                <article class="creator-profile-card">
                    <div class="profile-card-heading">
                        <p class="creator-kicker">STATUS PROFIL</p>
                        <span>0%</span>
                    </div>
                    <div class="profile-progress" aria-label="Profil selesai 0 persen"><span></span></div>
                    <h2>Profilmu baru dimulai.</h2>
                    <p>Lengkapi profil agar klien lebih mudah memahami keahlianmu.</p>
                    <a href="#pengaturan">Lengkapi profil <i data-lucide="arrow-up-right"></i></a>
                </article>
            </section>

            <section class="creator-bottom-grid">
                <article class="creator-onboarding" id="layanan">
                    <div>
                        <p class="creator-kicker">LANGKAH PERTAMA</p>
                        <h2>Ubah keahlianmu<br>menjadi layanan.</h2>
                    </div>
                    <div>
                        <p>Tulis layanan yang spesifik, tentukan ruang lingkupnya, lalu biarkan klien yang tepat menemukanmu.</p>
                        <a href="{{ route('freelancer.services.create') }}" class="creator-dark-action">Buat layanan pertama <i data-lucide="arrow-right"></i></a>
                    </div>
                </article>

                <article class="creator-checklist">
                    <header>
                        <div>
                            <p class="creator-kicker">CHECKLIST KREATOR</p>
                            <h2>Mulai dengan kuat</h2>
                        </div>
                        <span>0/3</span>
                    </header>
                    <ul>
                        <li><i data-lucide="circle"></i> Lengkapi informasi profil</li>
                        <li><i data-lucide="circle"></i> Buat layanan pertamamu</li>
                        <li><i data-lucide="circle"></i> Tambahkan contoh karya</li>
                    </ul>
                </article>
            </section>
        </main>
=======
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
>>>>>>> 5b14f3e1eefb1df257150f197a0b89751995f9ed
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
