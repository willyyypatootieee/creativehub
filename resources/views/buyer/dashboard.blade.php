
@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
@endsection

@section('content')
<div class="buyer-dashboard">

    <aside class="buyer-sidebar">
        <h2>CreativeHub</h2>

        <p class="sidebar-label">MENU</p>

       <a href="{{ route('buyer.dashboard') }}" class="active">
            Overview
        </a>

        <a href="{{ route('buyer.listings') }}">
            My Listings
        </a>

        <a href="{{ route('buyer.messages') }}">
            Messages
        </a>

        <a href="{{ route('buyer.reviews') }}">
            Reviews
        </a>

        <a href="{{ route('buyer.settings') }}">
            Settings
        </a>
    </aside>

    <main class="buyer-main">

        <div class="dashboard-header">
            <div>
                <p>BUYER DASHBOARD</p>
                <h1>Welcome back!</h1>
                <span>Kelola aktivitas dan pesanan jasa kamu.</span>
            </div>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <span>Total Orders</span>
                <h2>0</h2>
            </div>

            <div class="stat-card">
                <span>Active Orders</span>
                <h2>0</h2>
            </div>

            <div class="stat-card">
                <span>Completed Orders</span>
                <h2>0</h2>
            </div>
        </div>

        <section class="dashboard-section" id="listings">
            <h2>My Listings</h2>
            <p>Daftar jasa yang pernah kamu pesan akan muncul di sini.</p>
        </section>

        <section class="dashboard-section" id="messages">
            <h2>Messages</h2>
            <p>Lihat percakapanmu dengan penyedia jasa.</p>
        </section>

        <section class="dashboard-section" id="reviews">
            <h2>My Reviews</h2>
            <p>Ulasan yang pernah kamu berikan akan muncul di sini.</p>
        </section>

        <section class="dashboard-section" id="settings">
            <h2>Account Settings</h2>
            <p>Kelola informasi akun pembelimu.</p>
        </section>

    </main>
</div>
@endsection
