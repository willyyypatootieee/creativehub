@extends('layouts.app')
@section('title', 'Operasional | KreatifHub')
@section('styles')<link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">@endsection
@section('content')
    <main class="market-wrap workspace">
        <header><p>KREATIFHUB / ADMIN</p><h1>Operasional marketplace</h1><p>Tinjau pembayaran, sengketa, dan pencairan kreator.</p></header>
        <nav class="market-filters" aria-label="Filter pesanan">
            @foreach (['' => 'Semua', 'disputed' => 'Sengketa', 'payouts' => 'Siap dicairkan', 'failed' => 'Pembayaran gagal'] as $value => $label)
                <a href="{{ route('admin.dashboard', $value ? ['filter' => $value] : []) }}" @class(['selected' => $filter === $value])>{{ $label }}</a>
            @endforeach
        </nav>
        <section class="market-panel">
            @forelse ($orders as $order)
                <article class="market-activity">
                    <h2><a href="{{ route('orders.show', $order) }}">{{ $order->service_name }}</a></h2>
                    <p>{{ $order->order_number }} · {{ $order->buyer->name }} → {{ $order->freelancer?->name ?? '—' }} · Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</p>
                    <small>{{ $order->payment_status }} · {{ $order->work_status }} · {{ $order->payout_status }}</small>
                </article>
            @empty
                <p>Tidak ada pesanan.</p>
            @endforelse
            {{ $orders->links('pagination::simple-bootstrap-5') }}
        </section>
    </main>
@endsection
