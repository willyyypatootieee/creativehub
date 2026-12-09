<x-dashboard-shell :role="$user->hasRole('freelancer') ? 'seller' : 'buyer'" :active="$messages ? 'messages' : 'orders'" :title="$messages ? 'Pesan' : 'Pesanan'">
    <div class="kh-page-head"><div><h1>{{ $messages ? 'Pesan pesanan' : 'Pesanan' }}</h1><p>{{ $messages ? 'Buka ruang kerja pesanan untuk membaca atau mengirim pesan.' : 'Pantau pembayaran dan progres pekerjaanmu.' }}</p></div></div>
    <section class="kh-card">
        @forelse ($orders as $order)
            <div class="kh-card-header">
                <div><h2>{{ $order->service_name }}</h2><p>{{ $order->order_number }} · Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</p></div>
                <a class="kh-link" href="{{ route('orders.show', $order) }}">Detail pesanan</a>
            </div>
            @if ($messages && $order->activities->isNotEmpty())
                <p>{{ \Illuminate\Support\Str::limit($order->activities->first()->body, 100) }}</p>
            @endif
        @empty
            <p>Belum ada pesanan.</p>
        @endforelse
        {{ $orders->links('pagination::simple-bootstrap-5') }}
    </section>
</x-dashboard-shell>
