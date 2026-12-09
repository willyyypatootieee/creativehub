
@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/freelancer.css') }}">
@endsection

@section('content')
<div class="creator-dashboard">

    <aside class="creator-sidebar">
        <a href="{{ route('home') }}" class="creator-logo">Kreatif<span>Hub.</span></a>

        <div class="creator-profile">
            <div class="creator-avatar">
                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span>Kreator lepas</span>
            </div>
        </div>

        <nav class="creator-navigation">
            <a href="{{ route('freelancer.dashboard') }}">Ringkasan</a>
            <a href="{{ route('freelancer.services.index') }}" class="is-active">
                Layanan saya
            </a>
        </nav>

        <div class="creator-sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="creator-main">

        <header class="creator-header">
            <div>
                <p class="creator-kicker">DASBOR KREATOR</p>
                <h1>Layanan Saya</h1>
                <p>Kelola semua jasa kreatif yang kamu tawarkan.</p>
            </div>

            <a href="{{ route('freelancer.services.create') }}"
               class="creator-primary-action">
                + Buat Layanan
            </a>
        </header>

        @if (session('success'))
            <div class="checkout-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="creator-stats">
            <article>
                <span>Total Layanan</span>
                <strong>{{ $services->total() }}</strong>
                <small>Jasa yang kamu buat</small>
            </article>
        </section>

        <div class="products-grid">

            @forelse ($services as $service)
                <article class="product-card">

                    <div class="product-image">
                        @if ($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 alt="{{ $service->title }}">
                        @else
                            <div class="product-image-placeholder">
                                {{ $service->category->name }}
                            </div>
                        @endif
                    </div>

                    <div class="product-info">
                        <h3>{{ $service->title }}</h3>

                        <p>{{ $service->category->name }}</p>

                        <strong>
                            Rp{{ number_format($service->price, 0, ',', '.') }}
                        </strong>

                        <p>
                            Status:
                            {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                        </p>

                        <div class="product-bottom">
                            <a href="{{ route('freelancer.services.edit', $service) }}"
                               class="detail-button">
                                Edit
                            </a>

                            <form action="{{ route('freelancer.services.destroy', $service) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus jasa ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="detail-button">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </article>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Layanan</h3>
                    <p>Mulai buat jasa pertamamu di CreativeHub.</p>
                </div>
            @endforelse

        </div>

        {{ $services->links() }}

    </main>
</div>
@endsection
