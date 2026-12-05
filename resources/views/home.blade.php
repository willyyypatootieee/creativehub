
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')

<section class="hero-section">
    <div class="hero-content">
        <span class="hero-label">CREATIVEHUB MARKETPLACE</span>

        <h1>
            Bring Your Creative
            <span>Ideas to Life.</span>
        </h1>

        <p>
            Temukan talenta kreatif dan layanan profesional
            untuk membantu mewujudkan ide terbaikmu.
        </p>

        <div class="hero-buttons">
            <a href="{{ route('products.index') }}" class="btn-primary">
                Explore Services
            </a>

            <a href="{{ route('buyer.dashboard') }}" class="btn-secondary">
                My Dashboard
            </a>
        </div>
    </div>
</section>

<section class="home-services">
    <div class="home-section-heading">
        <span>OUR SERVICES</span>
        <h2>Explore Creative Services</h2>
        <p>Temukan layanan yang sesuai dengan kebutuhanmu.</p>
    </div>

    <div class="home-service-grid">
        <div class="home-service-card">
            <h3>Graphic Design</h3>
            <p>Desain visual untuk kebutuhan brand dan bisnis.</p>
        </div>

        <div class="home-service-card">
            <h3>Video Editing</h3>
            <p>Produksi dan editing video kreatif.</p>
        </div>

        <div class="home-service-card">
            <h3>Motion Graphics</h3>
            <p>Animasi visual untuk konten digital.</p>
        </div>
    </div>

    <div class="home-explore">
        <a href="{{ route('products.index') }}">
            Explore All Services →
        </a>
    </div>
</section>

<section class="home-cta">
    <h2>Ready to Start Your Creative Journey?</h2>
    <p>Temukan layanan kreatif terbaik hanya di CreativeHub.</p>

    <a href="{{ route('products.index') }}" class="btn-primary">
        Get Started
    </a>
</section>

@endsection
