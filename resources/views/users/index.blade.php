@extends('layouts.app')
@section('title', 'Talenta | KreatifHub')
@section('styles')<link rel="stylesheet" href="{{ asset('css/marketplace.css') }}">@endsection
@section('content')
    <main class="market-wrap workspace">
        <header><h1>Temukan freelancer</h1><p>Jelajahi profil kreator di KreatifHub.</p></header>
        <section class="market-listings">
            @forelse ($people as $freelancer)
                <article class="market-panel"><h2><a href="{{ route('users.show', $freelancer) }}">{{ $freelancer->name }}</a></h2></article>
            @empty
                <p>Belum ada freelancer.</p>
            @endforelse
        </section>
        {{ $people->links('pagination::simple-bootstrap-5') }}
    </main>
@endsection
