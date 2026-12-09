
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
                <h1>Edit Layanan</h1>
                <p>Perbarui informasi jasa yang kamu tawarkan.</p>
            </div>
        </header>

        <form action="{{ route('freelancer.services.update', $service) }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="checkout-form">

                <label for="title">Nama Layanan</label>
                <input type="text" id="title" name="title"
                       value="{{ old('title', $service->title) }}" required>
                @error('title')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="description">Deskripsi Layanan</label>
                <textarea name="description" id="description"
                          rows="5" required>{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label for="price">Harga (Rupiah)</label>
                <input type="number" id="price" name="price"
                       value="{{ old('price', $service->price) }}"
                       min="1" required>
                @error('price')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label>Gambar Saat Ini</label>
                @if ($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}"
                         alt="{{ $service->title }}"
                         style="max-width: 200px; margin-bottom: 12px;">
                @else
                    <p>Belum ada gambar.</p>
                @endif

                <label for="image">Ganti Gambar (Opsional)</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Format gambar maksimal 2 MB.</small>
                @error('image')
                    <p class="payment-status-notice">{{ $message }}</p>
                @enderror

                <label>
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                    Tampilkan layanan di marketplace
                </label>

                <button type="submit" class="checkout-submit">
                    Simpan Perubahan
                </button>

            </div>
        </form>

    </main>
</div>
@endsection
