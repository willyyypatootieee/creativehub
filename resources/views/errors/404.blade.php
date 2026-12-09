
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="error-page">

    <div class="error-number">404</div>

    <h1>Halaman Tidak Ditemukan</h1>

    <p>
        Maaf, halaman yang kamu cari tidak tersedia
        atau mungkin sudah dipindahkan.
    </p>

    <div class="error-actions">
        <a href="{{ route('home') }}">Kembali ke Beranda</a>
        <a href="{{ route('products.index') }}">Jelajahi Produk</a>
    </div>

</section>
@endsection
