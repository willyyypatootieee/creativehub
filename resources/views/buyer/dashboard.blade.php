@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
@endsection

@section('content')
    <div class="buyer-dashboard" data-buyer-dashboard>
        <x-buyer.sidebar />

        <main class="buyer-main">
            <section class="dashboard-panel" data-dashboard-panel="overview">
                <div class="dashboard-header">
                    <p>DASBOR PEMBELI</p>
                    <h1>Selamat datang kembali!</h1>
                    <span>Kelola aktivitas dan pesanan jasa kamu.</span>
                </div>

                <div class="dashboard-stats">
                    <div class="stat-card"><i data-lucide="shopping-bag"></i><span>Total pesanan</span><h2>0</h2></div>
                    <div class="stat-card"><i data-lucide="clock-3"></i><span>Pesanan aktif</span><h2>0</h2></div>
                    <div class="stat-card"><i data-lucide="circle-check"></i><span>Pesanan selesai</span><h2>0</h2></div>
                </div>
                <section class="dashboard-section chart-card"><div><h2>Aktivitas pesanan</h2><p>Pantau riwayat pemesanan layanan kreatifmu.</p></div><canvas id="buyer-chart" aria-label="Grafik aktivitas pesanan pembeli"></canvas></section>
            </section>

            <section class="dashboard-panel" data-dashboard-panel="orders" hidden>
                <div class="dashboard-header"><p>DASBOR PEMBELI</p><h1>Pesanan saya</h1><span>Daftar pesanan akan muncul setelah kamu memesan layanan.</span></div>
                <div class="dashboard-section">
                    <h2>Belum ada pesanan</h2>
                    <p>Jelajahi layanan kreatif dan mulai kolaborasi pertamamu.</p>
                </div>
            </section>

            <section class="dashboard-panel" data-dashboard-panel="messages" hidden>
                <div class="dashboard-header"><p>BUYER DASHBOARD</p><h1>Messages</h1><span>Kelola percakapan dengan penyedia jasa.</span></div>
                <div class="dashboard-section"><h2>Recent Conversations</h2><div class="message-item"><div><h3>Creative Studio</h3><p>Halo, apakah desainnya bisa disesuaikan?</p></div><span>Belum dibalas</span></div><div class="message-item"><div><h3>Motion Creator</h3><p>Terima kasih sudah menghubungi kami.</p></div><span>Contoh pesan</span></div></div>
            </section>

            <section class="dashboard-panel" data-dashboard-panel="reviews" hidden>
                <div class="dashboard-header"><p>BUYER DASHBOARD</p><h1>My Reviews</h1><span>Ulasan yang pernah kamu berikan kepada penyedia jasa.</span></div>
                <div class="dashboard-section"><h2>Recent Reviews</h2><div class="review-item"><div class="review-top"><div><h3>Creative Studio</h3><span>Graphic Design</span></div><div class="review-rating">★★★★★</div></div><p>Hasil desain sangat bagus dan sesuai dengan kebutuhan. Proses pengerjaan juga cepat.</p><small>Contoh ulasan</small></div></div>
            </section>

            <section class="dashboard-panel" data-dashboard-panel="settings" hidden>
                <div class="dashboard-header"><p>BUYER DASHBOARD</p><h1>Account Settings</h1><span>Kelola informasi profil akun CreativeHub kamu.</span></div>
                <div class="dashboard-section"><h2>Personal Information</h2><form class="settings-form"><div class="form-group"><label for="name">Full Name</label><input id="name" name="name" type="text" value="CreativeHub User"></div><div class="form-group"><label for="email">Email Address</label><input id="email" name="email" type="email" value="user@example.com"></div><div class="form-group"><label for="phone">Phone Number</label><input id="phone" name="phone" type="text" placeholder="Masukkan nomor telepon"></div><div class="form-group"><label for="location">Location</label><input id="location" name="location" type="text" placeholder="Masukkan lokasi"></div><button class="settings-button" type="submit">Save Changes</button></form></div>
            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script src="https://unpkg.com/lucide@latest"></script><script>lucide.createIcons();new Chart(document.getElementById('buyer-chart'),{type:'line',data:{labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],datasets:[{data:[0,0,0,0,0,0,0],borderColor:'#7560a8',backgroundColor:'rgba(117,96,168,.12)',fill:true,tension:.4,pointRadius:0}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}},x:{grid:{display:false}}}}});</script><script src="{{ asset('js/buyer-dashboard.js') }}" defer></script>
@endsection
