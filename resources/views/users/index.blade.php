
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<section class="users-page">

    <div class="users-heading">
        <span class="users-subtitle">CREATIVEHUB COMMUNITY</span>
        <h1>Temukan Freelancer Terbaik</h1>
        <p>Kenali para profesional kreatif dan temukan keahlian yang sesuai dengan kebutuhanmu.</p>
    </div>

    <div class="users-grid">

       @forelse ($people as $index => $person)
            <div class="user-card">

                <div class="user-card-avatar">
                    {{ strtoupper(substr($person['name'], 0, 1)) }}
                </div>

                <div class="user-card-info">
                    <h3>{{ $person['name'] }}</h3>
                    <p class="user-card-role">{{ $person['role'] }}</p>

                    <p class="user-card-location">
                        📍 {{ $person['location'] }}
                    </p>

                    <div class="user-card-rating">
                        ★ {{ $person['rating'] }}
                    </div>

                    <p class="user-card-skills">
                        {{ $person['skills'] }}
                    </p>

                    <a href="{{ route('users.show', $index + 1) }}"
                       class="user-detail-button">
                        Lihat Profil
                    </a>
                </div>

            </div>
        @empty
    <div class="empty-state">
        <div class="empty-state-icon">👥</div>
        <h3>Belum Ada Freelancer</h3>
        <p>Saat ini belum ada freelancer yang tersedia.</p>
        <a href="{{ route('products.index') }}">Jelajahi Layanan</a>
    </div>
@endforelse

    </div>

</section>
@endsection
