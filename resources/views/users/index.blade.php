@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/people.css') }}">
@endsection

@section('content')
    <main class="people-page">
        <header class="people-hero">
            <p class="eyebrow">TEMUKAN PARTNER KREATIFMU</p>
            <h1>Talenta yang mengubah ide baik menjadi karya hebat.</h1>
            <p>Temukan profesional independen terpilih untuk setiap tahap proyek berikutnya.</p>
        </header>

        <section class="people-grid">
            @foreach ($people as $person)
                <article class="person-card">
                    <div class="person-avatar">{{ mb_substr($person['name'], 0, 1) }}</div>
                    <p class="person-location"><i data-lucide="map-pin"></i>{{ $person['location'] }}</p>
                    <h2>{{ $person['name'] }}</h2>
                    <h3>{{ $person['role'] }}</h3>
                    <p>{{ $person['skills'] }}</p>
                    <div class="person-footer">
                        <span><i data-lucide="star"></i>{{ $person['rating'] }}</span>
                        <a href="{{ route('products.index') }}">Lihat layanan <i data-lucide="arrow-up-right"></i></a>
                    </div>
                </article>
            @endforeach
        </section>
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
@endsection
