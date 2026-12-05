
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
        <a href="{{ route('buyer.reviews') }}">Reviews</a>
        <a href="{{ route('buyer.settings') }}" class="active">Settings</a>
    </aside>

    <main class="buyer-main">

        <div class="dashboard-header">
            <p>BUYER DASHBOARD</p>
            <h1>Account Settings</h1>
            <span>Kelola informasi profil akun CreativeHub kamu.</span>
        </div>

        <div class="dashboard-section">
            <h2>Personal Information</h2>

            <form action="#" method="POST" class="settings-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name"
                        value="CreativeHub User">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        value="user@example.com">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                        placeholder="Masukkan nomor telepon">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location"
                        placeholder="Masukkan lokasi">
                </div>

                <button type="submit" class="settings-button">
                    Save Changes
                </button>
            </form>
        </div>

    </main>
</div>
@endsection
