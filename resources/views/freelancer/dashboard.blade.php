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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();

        new Chart(document.getElementById('freelancer-chart'), {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    data: [0, 0, 0, 0, 0, 0, 0],
                    borderColor: '#7560a8',
                    backgroundColor: 'rgba(117, 96, 168, 0.12)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                }],
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } },
                },
            },
        });
    </script>
@endsection
