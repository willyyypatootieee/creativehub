@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
    <main class="products-page">
        <section class="payment-status-card">
            <p class="subtitle">STATUS PEMBAYARAN</p>
            <h1>
                @if ($order->payment_status === 'paid')
                    Pembayaran diterima.
                @elseif ($order->payment_status === 'failed')
                    Pembayaran belum berhasil.
                @elseif ($order->payment_status === 'refunded')
                    Pengembalian dana tercatat.
                @else
                    Pembayaran sedang diproses.
                @endif
            </h1>
            <p>Pesanan <strong>{{ $order->order_number }}</strong> untuk {{ $order->service_name }}.</p>
            <div class="payment-status-details">
                <span>Total pembayaran</span>
                <strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong>
                <span>Status</span>
                <strong>{{ match ($order->payment_status) { 'paid' => 'Lunas', 'failed' => 'Gagal', 'refunded' => 'Dikembalikan', default => 'Menunggu pembayaran' } }}</strong>
            </div>

            @if (filled($order->buyer_notes))
                <p><strong>Catatan pesanan:</strong> {{ $order->buyer_notes }}</p>
            @endif

            @if (session('payment_notice'))
                <p class="payment-status-notice">{{ session('payment_notice') }}</p>
            @endif

            @if ($order->payment_status === 'pending' && $order->snap_redirect_url)
                <a href="{{ $order->snap_redirect_url }}" class="detail-button">Lanjutkan pembayaran</a>
            @endif
            <a href="{{ route('buyer.dashboard') }}" class="detail-button">Kembali ke dasbor</a>
            <a href="{{ route('orders.show', $order) }}" class="detail-button">Buka pesanan</a>
        </section>
    </main>
@endsection
