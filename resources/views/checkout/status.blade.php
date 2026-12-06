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
                @else
                    Pembayaran sedang diproses.
                @endif
            </h1>
            <p>Pesanan <strong>{{ $order->order_number }}</strong> untuk {{ $order->service_name }}.</p>
            <div class="payment-status-details">
                <span>Total pembayaran</span>
                <strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong>
                <span>Status</span>
                <strong>{{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'failed' ? 'Gagal' : 'Menunggu pembayaran') }}</strong>
            </div>

            @if (session('payment_notice'))
                <p class="payment-status-notice">{{ session('payment_notice') }}</p>
            @endif

            <a href="{{ route('products.index') }}" class="detail-button">Kembali ke layanan</a>
        </section>
    </main>
@endsection
