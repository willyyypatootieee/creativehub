<x-dashboard-shell
    role="buyer"
    active="settings"
    title="Account Settings | KreatifHub"
    cta-label="Jelajahi layanan"
    :cta-href="route('products.index')"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Pembeli</p>
            <h1>Account Settings</h1>
            <p class="kh-page-subtitle">Kelola profil, keamanan akun, preferensi notifikasi, dan metode pembayaran.</p>
        </div>
    </div>

    <section class="kh-settings-grid" data-kh-settings>
        <aside class="kh-card" style="padding:12px">
            <nav class="kh-settings-nav" aria-label="Kategori pengaturan">
                <button type="button" class="kh-settings-tab is-active" data-settings-tab="profile">
                    <i data-lucide="user"></i> Profil Akun
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="security">
                    <i data-lucide="shield-check"></i> Keamanan
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="notifications">
                    <i data-lucide="bell"></i> Notifikasi
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="billing">
                    <i data-lucide="credit-card"></i> Pembayaran
                </button>
            </nav>
        </aside>

        <div>
            <article class="kh-card" data-settings-panel="profile">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Informasi Pribadi</h2>
                </div>
                <form class="kh-form-grid" data-kh-demo-form="Profil akun pembeli berhasil diperbarui.">
                    <div class="kh-field">
                        <label for="buyer-name">Nama Lengkap</label>
                        <input type="text" id="buyer-name" value="{{ auth()->user()->name }}">
                    </div>
                    <div class="kh-field">
                        <label for="buyer-email">Alamat Email</label>
                        <input type="email" id="buyer-email" value="{{ auth()->user()->email }}">
                    </div>
                    <div class="kh-field">
                        <label for="buyer-phone">Nomor WhatsApp / Telepon</label>
                        <input type="text" id="buyer-phone" placeholder="+62 812-3456-7890">
                    </div>
                    <div class="kh-field">
                        <label for="buyer-city">Kota / Lokasi</label>
                        <input type="text" id="buyer-city" placeholder="Jakarta, Indonesia">
                    </div>
                    <div class="kh-field is-full">
                        <label for="buyer-bio">Preferensi Proyek / Catatan Singkat</label>
                        <textarea id="buyer-bio" rows="3" placeholder="Ceritakan kebutuhan kreatif yang sering kamu cari..."></textarea>
                    </div>
                    <div class="kh-field is-full" style="align-items:flex-end">
                        <button type="submit" class="kh-btn kh-btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </article>

            <article class="kh-card" data-settings-panel="security" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Ubah Kata Sandi</h2>
                </div>
                <form class="kh-form-grid" data-kh-demo-form="Kata sandi berhasil diperbarui.">
                    <div class="kh-field is-full">
                        <label for="buyer-curr-pass">Kata Sandi Saat Ini</label>
                        <input type="password" id="buyer-curr-pass" required>
                    </div>
                    <div class="kh-field">
                        <label for="buyer-new-pass">Kata Sandi Baru</label>
                        <input type="password" id="buyer-new-pass" required>
                    </div>
                    <div class="kh-field">
                        <label for="buyer-conf-pass">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="buyer-conf-pass" required>
                    </div>
                    <div class="kh-field is-full" style="align-items:flex-end">
                        <button type="submit" class="kh-btn kh-btn-primary">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </article>

            <article class="kh-card" data-settings-panel="notifications" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Preferensi Notifikasi</h2>
                </div>
                <div class="kh-toggle-row">
                    <div>
                        <strong style="font-size:14px">Pembaruan Status Pesanan</strong>
                        <p style="margin:3px 0 0;font-size:12px;color:var(--kh-muted)">Notifikasi email saat pembayaran Midtrans terkonfirmasi.</p>
                    </div>
                    <label class="kh-switch"><input type="checkbox" checked><span class="kh-switch-slider"></span></label>
                </div>
                <div class="kh-toggle-row">
                    <div>
                        <strong style="font-size:14px">Pesan Baru dari Kreator</strong>
                        <p style="margin:3px 0 0;font-size:12px;color:var(--kh-muted)">Dapatkan peringatan instan saat kreator membalas chat.</p>
                    </div>
                    <label class="kh-switch"><input type="checkbox" checked><span class="kh-switch-slider"></span></label>
                </div>
            </article>

            <article class="kh-card" data-settings-panel="billing" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Metode Pembayaran</h2>
                </div>
                <p style="margin:0 0 14px;font-size:13px;color:var(--kh-muted)">
                    Pembayaran pesanan diproses secara aman melalui Midtrans (QRIS, Virtual Account, dan Kartu Kredit/Debit).
                </p>
                <span class="kh-badge is-paid">Midtrans Snap Terhubung</span>
            </article>
        </div>
    </section>
</x-dashboard-shell>
