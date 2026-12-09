
@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/freelancer.css') }}">
@endsection

@section('content')
<div class="creator-dashboard">
    <main class="creator-main">

        <a href="{{ route('freelancer.services.index') }}" class="detail-back">
            &larr; Kembali ke Layanan Saya
        </a>

        <header class="creator-header">
            <div>
                <p class="creator-kicker">CREATIVEHUB MARKETPLACE</p>
                <h1>Buat Layanan Baru</h1>
                <p>Tambahkan jasa kreatif yang ingin kamu tawarkan.</p>
            </div>
        </header>

        <form action="{{ route('freelancer.services.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="checkout-form">

                <label for="title">Nama Layanan</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title') }}"
                       placeholder="Contoh: Jasa Desain Logo"
                       required>
                @error('title')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="description">Deskripsi Layanan</label>
                <textarea name="description" id="description"
                          rows="5" required
                          placeholder="Jelaskan layanan yang kamu tawarkan...">{{ old('description') }}</textarea>
                @error('description')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="price">Harga (Rupiah)</label>
                <input type="number" id="price" name="price"
                       value="{{ old('price') }}"
                       min="1" placeholder="Contoh: 150000" required>
                @error('price')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="image">Gambar Layanan</label>
                <input type="file" id="image" name="image"
                       accept="image/*">
                <small>Format gambar maksimal 2 MB.</small>
                @error('image')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <button type="submit" class="checkout-submit">
                    Simpan Layanan
                </button>

            </div>
        </form>

    </main>
</div>
@endsection
