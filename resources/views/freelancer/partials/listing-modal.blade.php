<div class="kh-modal" id="seller-listing-modal" role="dialog" aria-modal="true" aria-labelledby="seller-listing-title">
    <div class="kh-modal-dialog">
        <div class="kh-card-header">
            <h2 class="kh-card-title" id="seller-listing-title">Buat / Edit Layanan</h2>
            <button type="button" class="kh-icon-btn" data-kh-close-modal aria-label="Tutup">
                <i data-lucide="x"></i>
            </button>
        </div>
        <form class="kh-form-grid" data-kh-demo-form="Layanan berhasil disimpan ke etalase.">
            <div class="kh-field is-full">
                <label for="listing-title">Judul Layanan</label>
                <input type="text" id="listing-title" placeholder="Contoh: Brand Identity & Logo Kit" required>
            </div>
            <div class="kh-field">
                <label for="listing-cat">Kategori</label>
                <select id="listing-cat">
                    <option>Graphic Design</option>
                    <option>UI/UX Design</option>
                    <option>Video &amp; Motion</option>
                    <option>Web Development</option>
                </select>
            </div>
            <div class="kh-field">
                <label for="listing-price">Harga Mulai (Rp)</label>
                <input type="number" id="listing-price" placeholder="450000" required>
            </div>
            <div class="kh-field is-full">
                <label for="listing-desc">Deskripsi &amp; Ruang Lingkup</label>
                <textarea id="listing-desc" rows="4" placeholder="Jelaskan deliverable, estimasi pengerjaan, dan jumlah revisi..." required></textarea>
            </div>
            <div class="kh-field is-full" style="flex-direction:row;justify-content:flex-end;gap:10px">
                <button type="button" class="kh-btn kh-btn-outline" data-kh-close-modal>Batal</button>
                <button type="submit" class="kh-btn kh-btn-primary">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>
