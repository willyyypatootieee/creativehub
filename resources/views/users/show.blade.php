
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">
    <a href="{{ route('products.index') }}" class="detail-button">
        Kembali ke Produk
    </a>

    <div class="product-card" style="max-width: 750px; margin: 35px auto;">
        <div class="product-info">
            <p class="subtitle">CREATIVEHUB MEMBER</p>

            <h1>{{ $user['name'] }}</h1>

            <h3>{{ $user['role'] }}</h3>

            <p>{{ $user['description'] }}</p>

            <p style="margin-top: 15px;">
                Lokasi: {{ $user['location'] }}
            </p>

            <h3 style="margin-top: 25px;">Keahlian</h3>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px;">
                @foreach ($user['skills'] as $skill)
                    <span style="background: #eeeaf8; padding: 8px 14px; border-radius: 20px;">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
