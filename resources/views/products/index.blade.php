
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="products-page">
    <div class="products-header">
        <p class="subtitle">CREATIVEHUB MARKETPLACE</p>
        <h1>Temukan Jasa Kreatif</h1>
        <p>
            Temukan layanan kreatif terbaik untuk membantu
            mewujudkan ide dan kebutuhanmu.
        </p>
    </div>

    <div class="products-grid">
        @php
            $products = [
                [
                    'name' => 'Graphic Design',
                    'description' => 'Desain visual untuk kebutuhan brand dan bisnis.',
                    'price' => 'Rp150.000'
                ],
                [
                    'name' => 'Video Editing',
                    'description' => 'Editing video kreatif dan profesional.',
                    'price' => 'Rp200.000'
                ],
                [
                    'name' => 'Motion Graphics',
                    'description' => 'Animasi visual untuk konten digital.',
                    'price' => 'Rp250.000'
                ],
                [
                    'name' => 'Social Media Design',
                    'description' => 'Desain konten untuk media sosial.',
                    'price' => 'Rp100.000'
                ],
            ];
        @endphp

        @foreach ($products as $product)
            <div class="product-card">
                <div class="product-image">
                    <span>Creative Service</span>
                </div>

                <div class="product-info">
                    <h3>{{ $product['name'] }}</h3>
                    <p>{{ $product['description'] }}</p>

                    <div class="product-bottom">
                        <strong>{{ $product['price'] }}</strong>
                        <a href="{{ route('products.show', $loop->iteration) }}"
                        class="detail-button">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
