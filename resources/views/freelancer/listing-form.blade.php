<x-dashboard-shell role="seller" active="listings" title="Kelola Layanan">
    <div class="kh-page-head"><div><h1>{{ $listing->exists ? 'Edit layanan' : 'Buat layanan' }}</h1></div></div>
    <section class="kh-card">
        @if ($errors->any())
            <ul role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        @endif
        <form class="kh-form-grid kh-listing-form" method="POST" action="{{ $listing->exists ? route('freelancer.listings.update', $listing) : route('freelancer.listings.store') }}">
            @csrf
            @if ($listing->exists) @method('PUT') @endif
            <label>Judul <input name="title" required maxlength="120" value="{{ old('title', $listing->title) }}"></label>
            <label>Deskripsi <textarea name="description" required maxlength="5000" rows="5">{{ old('description', $listing->description) }}</textarea></label>
            <label>Kategori <select name="category" required>
                @foreach (\App\Models\Listing::CATEGORIES as $category)
                    <option @selected(old('category', $listing->category) === $category)>{{ $category }}</option>
                @endforeach
            </select></label>
            <label>Spesialisasi Image Editing <select name="specialty">
                <option value="">Tanpa spesialisasi</option>
                @foreach (\App\Models\Listing::IMAGE_SPECIALTIES as $specialty)
                    <option @selected(old('specialty', $listing->specialty) === $specialty)>{{ $specialty }}</option>
                @endforeach
            </select></label>
            <label>Harga (Rp) <input type="number" name="price" required min="1000" max="1000000000" value="{{ old('price', $listing->price) }}"></label>
            <label>Hari pengerjaan <input type="number" name="delivery_days" required min="1" max="365" value="{{ old('delivery_days', $listing->delivery_days) }}"></label>
            <label>URL gambar (HTTPS) <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($listing->image_url ?? '', 'https://') ? $listing->image_url : '') }}" placeholder="{{ $listing->image_url ? 'Kosongkan untuk memakai gambar saat ini' : 'https://…' }}"></label>
            <label>Status <select name="status">
                @foreach (['draft' => 'Draf', 'published' => 'Terbitkan', 'paused' => 'Jeda'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $listing->status) === $value)>{{ $label }}</option>
                @endforeach
            </select></label>
            <button class="kh-btn kh-btn-primary" type="submit">Simpan layanan</button>
        </form>
    </section>
</x-dashboard-shell>
