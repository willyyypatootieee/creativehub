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
                    <h1>Pesanan dan pembayaran</h1>
                    <span>Pantau pembayaran layananmu dari satu tempat.</span>
                </div>

                <div class="dashboard-stats">
                    <div class="stat-card"><i data-lucide="shopping-bag"></i><span>Total pesanan</span><h2>{{ $totalOrders }}</h2></div>
                    <div class="stat-card"><i data-lucide="clock-3"></i><span>Menunggu pembayaran</span><h2>{{ $pendingOrders }}</h2></div>
                    <div class="stat-card"><i data-lucide="circle-check"></i><span>Pembayaran sukses</span><h2>{{ $paidOrders }}</h2></div>
                </div>

                <section class="dashboard-section order-status-section">
                    <div class="section-heading">
                        <div>
                            <h2>Status pembayaran</h2>
                            <p>{{ $failedOrders }} pembayaran kedaluwarsa atau gagal.</p>
                        </div>
                        <a href="#orders" data-dashboard-tab="orders">Lihat semua</a>
                    </div>

                    @forelse ($orders->take(5) as $order)
                        @php
                            $paymentStatus = match ($order->payment_status) {
                                'paid' => ['label' => 'Sukses', 'class' => 'is-paid'],
                                'failed' => ['label' => 'Kedaluwarsa / gagal', 'class' => 'is-failed'],
                                default => ['label' => 'Menunggu pembayaran', 'class' => 'is-pending'],
                            };
                        @endphp
                        <article class="payment-order">
                            <div>
                                <h3>{{ $order->service_name }}</h3>
                                <p>{{ $order->order_number }} · {{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="payment-order-meta">
                                <strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong>
                                <span class="payment-badge {{ $paymentStatus['class'] }}">{{ $paymentStatus['label'] }}</span>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <i data-lucide="receipt-text"></i>
                            <div><h3>Belum ada pesanan</h3><p>Pesanan yang kamu buat akan muncul di sini.</p></div>
                            <a href="{{ route('products.index') }}">Jelajahi layanan</a>
                        </div>
                    @endforelse
                </section>
            </section>

            <section class="dashboard-panel" data-dashboard-panel="orders" hidden>
                <div class="dashboard-header"><p>DASBOR PEMBELI</p><h1>Semua pesanan</h1><span>Status pembayaran diperbarui dari Midtrans.</span></div>
                <section class="dashboard-section order-status-section">
                    @forelse ($orders as $order)
                        @php
                            $paymentStatus = match ($order->payment_status) {
                                'paid' => ['label' => 'Sukses', 'class' => 'is-paid'],
                                'failed' => ['label' => 'Kedaluwarsa / gagal', 'class' => 'is-failed'],
                                default => ['label' => 'Menunggu pembayaran', 'class' => 'is-pending'],
                            };
                        @endphp
                        <article class="payment-order">
                            <div><h3>{{ $order->service_name }}</h3><p>{{ $order->order_number }} · {{ $order->created_at->format('d M Y, H:i') }}</p></div>
                            <div class="payment-order-meta"><strong>Rp{{ number_format($order->gross_amount, 0, ',', '.') }}</strong><span class="payment-badge {{ $paymentStatus['class'] }}">{{ $paymentStatus['label'] }}</span></div>
                        </article>
                    @empty
                        <div class="empty-state"><i data-lucide="receipt-text"></i><div><h3>Belum ada pesanan</h3><p>Pesanan yang kamu buat akan muncul di sini.</p></div></div>
                    @endforelse
                </section>
            </section>
        </main>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    <script src="{{ asset('js/buyer-dashboard.js') }}" defer></script>
@endsection
