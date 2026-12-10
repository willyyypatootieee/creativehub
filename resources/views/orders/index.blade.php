@php
    $isSeller = $user->hasRole('freelancer');
    $workLabels = [
        'in_progress' => 'Dikerjakan',
        'delivered' => 'Menunggu penerimaan',
        'revision_requested' => 'Perlu revisi',
        'completed' => 'Selesai',
        'disputed' => 'Dalam peninjauan',
        'cancelled' => 'Dibatalkan',
    ];
    $paymentLabels = ['pending' => 'Menunggu pembayaran', 'paid' => 'Lunas', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan'];
@endphp

<x-dashboard-shell :role="$isSeller ? 'seller' : 'buyer'" active="orders" title="Pesanan">
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">{{ $isSeller ? 'Kelola pekerjaan' : 'Lacak layanan' }}</p>
            <h1>{{ $isSeller ? 'Pesanan masuk' : 'Pesanan saya' }}</h1>
            <p class="kh-page-subtitle">{{ $isSeller ? 'Pantau pekerjaan aktif dan kirim hasil kepada pembeli.' : 'Pantau pembayaran dan progres layanan yang kamu pesan.' }}</p>
        </div>
        @if (! $isSeller)
            <a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary"><i data-lucide="compass"></i> Jelajahi layanan</a>
        @endif
    </div>

    <section class="kh-card kh-order-list">
        @forelse ($orders as $order)
            @php
                $workLabel = $workLabels[$order->work_status] ?? 'Menunggu';
                $workClass = match ($order->work_status) {
                    'completed' => 'is-paid',
                    'disputed', 'cancelled' => 'is-failed',
                    default => 'is-pending',
                };
                $paymentClass = match ($order->payment_status) {
                    'paid' => 'is-paid',
                    'failed', 'refunded' => 'is-failed',
                    default => 'is-pending',
                };
            @endphp
            <article class="kh-order-card">
                <div class="kh-order-main">
                    <span class="kh-order-icon"><i data-lucide="package"></i></span>
                    <div>
                        <p class="kh-order-number">{{ $order->order_number }} · {{ $order->created_at->translatedFormat('j M Y') }}</p>
                        <h2><a href="{{ route('orders.show', $order) }}">{{ $order->service_name }}</a></h2>
                        <p>{{ $isSeller ? 'Pembeli' : 'Kreator' }}: {{ $isSeller ? $order->buyer->name : ($order->freelancer?->name ?? 'Kreator') }}</p>
                    </div>
                </div>
                <div class="kh-order-meta">
                    <strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong>
                    <div class="kh-order-badges">
                        <span class="kh-badge {{ $paymentClass }}">{{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}</span>
                        @if ($order->payment_status === 'paid')
                            <span class="kh-badge {{ $workClass }}">{{ $workLabel }}</span>
                        @endif
                    </div>
                </div>
                <a class="kh-btn kh-btn-outline kh-btn-sm" href="{{ route('orders.show', $order) }}">Detail pesanan</a>
            </article>
        @empty
            <div class="kh-empty-state">
                <span><i data-lucide="shopping-bag"></i></span>
                <h2>{{ $isSeller ? 'Belum ada pesanan masuk' : 'Belum ada pesanan' }}</h2>
                <p>{{ $isSeller ? 'Pesanan berbayar akan muncul di sini.' : 'Mulai dari layanan yang sesuai dengan kebutuhanmu.' }}</p>
                @if (! $isSeller)<a href="{{ route('products.index') }}" class="kh-btn kh-btn-primary">Jelajahi layanan</a>@endif
            </div>
        @endforelse
        <div class="kh-pagination">{{ $orders->links('pagination::simple-bootstrap-5') }}</div>
    </section>
</x-dashboard-shell>
