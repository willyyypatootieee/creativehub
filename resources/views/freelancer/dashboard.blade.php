<x-dashboard-shell role="seller" active="dashboard" title="Dasbor Kreator" cta-label="Buat layanan" :cta-href="route('freelancer.listings.create')">
    <div class="kh-page-head"><div><h1>Dasbor Kreator</h1><p>Pantau pesanan dan kelola etalase layananmu.</p></div></div>
    <section class="kh-stats-grid" aria-label="Ringkasan kreator">
        @foreach (['Layanan terbit' => $publishedCount, 'Pesanan aktif' => $activeCount, 'Pesanan selesai' => $completedCount] as $label => $count)
            <article class="kh-stat-card"><span class="kh-stat-label">{{ $label }}</span><h2 class="kh-stat-value">{{ $count }}</h2></article>
        @endforeach
    </section>
    <section class="kh-card">
        <div class="kh-card-header"><h2>Pesanan dibayar terbaru</h2><a class="kh-link" href="{{ route('orders.index') }}">Lihat semua</a></div>
        @forelse ($orders as $order)
            <p><a class="kh-link" href="{{ route('orders.show', $order) }}">{{ $order->service_name }}</a> · {{ $order->order_number }}</p>
        @empty
            <p>Belum ada pesanan yang dibayar.</p>
        @endforelse
    </section>
    <section class="kh-card">
        <div class="kh-card-header"><h2>Layanan terbaru</h2><a class="kh-link" href="{{ route('freelancer.listings') }}">Kelola layanan</a></div>
        @forelse ($listings as $listing)
            <p><a class="kh-link" href="{{ route('freelancer.listings.edit', $listing) }}">{{ $listing->title }}</a></p>
        @empty
            <p>Belum ada layanan.</p>
        @endforelse
    </section>
</x-dashboard-shell>
