
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
@endsection

@section('content')
<div class="buyer-dashboard">

    <aside class="buyer-sidebar">
        <h2>CreativeHub</h2>

        <p class="sidebar-label">MENU</p>

        <a href="{{ route('buyer.dashboard') }}">Overview</a>
        <a href="{{ route('buyer.dashboard') }}#listings">My Listings</a>
        <a href="{{ route('buyer.messages') }}">Messages</a>
        <a href="{{ route('buyer.reviews') }}" class="active">Reviews</a>
        <a href="{{ route('buyer.dashboard') }}#settings">Settings</a>
    </aside>

    <main class="buyer-main">

        <div class="dashboard-header">
            <p>BUYER DASHBOARD</p>
            <h1>My Reviews</h1>
            <span>Ulasan yang pernah kamu berikan kepada penyedia jasa.</span>
        </div>

        <div class="dashboard-section">
            <h2>Recent Reviews</h2>

            <div class="review-item">
                <div class="review-top">
                    <div>
                        <h3>Creative Studio</h3>
                        <span>Graphic Design</span>
                    </div>

                    <div class="review-rating">★★★★★</div>
                </div>

                <p>
                    Hasil desain sangat bagus dan sesuai dengan
                    kebutuhan. Proses pengerjaan juga cepat.
                </p>

                <small>Contoh ulasan</small>
            </div>

            <div class="review-item">
                <div class="review-top">
                    <div>
                        <h3>Motion Creator</h3>
                        <span>Motion Graphics</span>
                    </div>

                    <div class="review-rating">★★★★☆</div>
                </div>

                <p>
                    Animasi cukup bagus dan komunikasinya berjalan
                    dengan baik.
                </p>

                <small>Contoh ulasan</small>
            </div>

        </div>

    </main>
</div>
@endsection
