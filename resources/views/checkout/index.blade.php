@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="checkout-page">

    <a href="{{ route('products.show', $listing) }}" class="detail-back">
        &larr; Kembali ke Produk
    </a>

    <div class="checkout-container">

        <div class="checkout-form">
            <span class="users-subtitle">CREATIVEHUB CHECKOUT</span>

            <h1>Pesan Layanan</h1>
            <p>Periksa ringkasan pesanan sebelum melanjutkan ke pembayaran Midtrans.</p>

            @error('payment')
                <p class="checkout-error" role="alert">{{ $message }}</p>
            @enderror

            <form action="{{ route('checkout.store', $listing) }}" method="POST" data-full-navigation>
                @csrf

                <div class="checkout-field">
                    <strong>{{ $buyer->name }}</strong>
                    <p>{{ $buyer->email }}</p>
                </div>

                <div class="checkout-field">
                    <label for="buyer_notes">Catatan Pesanan (opsional)</label>
                    <textarea
                        id="buyer_notes"
                        name="buyer_notes"
                        rows="4"
                        maxlength="1000"
                        placeholder="Jelaskan kebutuhan layananmu..."
                    >{{ old('buyer_notes') }}</textarea>
                    @error('buyer_notes')
                        <p class="checkout-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="checkout-submit">
                    Bayar dengan Midtrans
                </button>
            </form>
        </div>

        <div class="checkout-summary">
            <h2>Ringkasan Pesanan</h2>

            <div class="checkout-product">
                @if ($listing->image_url)
                    <img src="{{ $listing->image_url }}" alt="">
                @endif

                <div>
                    <h3>{{ $listing->title }}</h3>
                    <p>{{ $listing->category }}</p>
                </div>
            </div>

            <div class="checkout-summary-detail">
                <span>Penyedia Layanan</span>
                <strong>{{ $listing->freelancer->name }}</strong>
            </div>

            <div class="checkout-summary-detail">
                <span>Estimasi pengerjaan</span>
                <strong>{{ $listing->delivery_days }} hari</strong>
            </div>

            <div class="checkout-total">
                <span>Total Harga</span>
                <strong>Rp{{ number_format($listing->price, 0, ',', '.') }}</strong>
            </div>
        </div>

    </div>
</section>
@endsection
