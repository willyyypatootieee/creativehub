
@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
@endsection

@section('content')
<div class="dashboard-container">

    <aside class="dashboard-sidebar">
        <h2>CreativeHub</h2>

        <a href="{{ route('buyer.dashboard') }}">Overview</a>
        <a href="{{ route('buyer.listings') }}" class="active">My Listings</a>
        <a href="{{ route('buyer.messages') }}">Messages</a>
        <a href="{{ route('buyer.reviews') }}">Reviews</a>
        <a href="{{ route('buyer.settings') }}">Settings</a>
    </aside>

    <main class="dashboard-content">
        <h1>My Listings</h1>
        <p>Manage your creative services.</p>

        <div class="dashboard-section">
            <h3>Your Services</h3>

            <div class="listing-item">
                <div>
                    <h4>Graphic Design</h4>
                    <p>Creative poster and branding design.</p>
                    <span>Rp150.000</span>
                </div>
                <span class="listing-status">Active</span>
            </div>

            <div class="listing-item">
                <div>
                    <h4>Video Editing</h4>
                    <p>Professional video editing service.</p>
                    <span>Rp250.000</span>
                </div>
                <span class="listing-status">Active</span>
            </div>
        </div>
    </main>

</div>
@endsection
