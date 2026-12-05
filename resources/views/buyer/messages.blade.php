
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
        <a href="{{ route('buyer.messages') }}" class="active">Messages</a>
        <a href="{{ route('buyer.dashboard') }}#reviews">Reviews</a>
        <a href="{{ route('buyer.dashboard') }}#settings">Settings</a>
    </aside>

    <main class="buyer-main">
        <div class="dashboard-header">
            <p>BUYER DASHBOARD</p>
            <h1>Messages</h1>
            <span>Kelola percakapan dengan penyedia jasa.</span>
        </div>

        <div class="dashboard-section">
            <h2>Recent Conversations</h2>

            <div class="message-item">
                <div>
                    <h3>Creative Studio</h3>
                    <p>Halo, apakah desainnya bisa disesuaikan?</p>
                </div>
                <span>Belum dibalas</span>
            </div>

            <div class="message-item">
                <div>
                    <h3>Motion Creator</h3>
                    <p>Terima kasih sudah menghubungi kami.</p>
                </div>
                <span>Contoh pesan</span>
            </div>
        </div>
    </main>

</div>
@endsection
