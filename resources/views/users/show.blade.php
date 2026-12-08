
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="user-detail-page">

    <a href="{{ route('users.index') }}" class="detail-back">
        &larr; Kembali ke Daftar Freelancer
    </a>

    <div class="user-detail-card">

        <div class="user-detail-header">
            <div class="user-avatar">
                {{ strtoupper(substr($user['name'], 0, 1)) }}
            </div>

            <div>
                <span class="user-label">CREATIVEHUB MEMBER</span>
                <h1>{{ $user['name'] }}</h1>
                <p>{{ $user['role'] }}</p>
            </div>
        </div>

        <div class="user-rating">
            <span>★ {{ $user['rating'] }}</span>
            <span>{{ $user['reviews'] }} ulasan</span>
        </div>

        <div class="user-detail-section">
            <h3>Tentang Freelancer</h3>
            <p>{{ $user['description'] }}</p>
        </div>

        <div class="user-detail-section">
            <h3>Lokasi</h3>
            <p>{{ $user['location'] }}</p>
        </div>

        <div class="user-detail-section">
            <h3>Keahlian</h3>

            <div class="user-skills">
                @foreach ($user['skills'] as $skill)
                    <span>{{ $skill }}</span>
                @endforeach
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="user-contact-button">
            Lihat Layanan
        </a>

    </div>
</section>
@endsection
