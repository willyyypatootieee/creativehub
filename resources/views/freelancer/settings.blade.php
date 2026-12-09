<x-dashboard-shell
    role="seller"
    active="settings"
    title="Settings | Dasbor Kreator"
    cta-label="Buat layanan"
    cta-modal="seller-listing-modal"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Seller / Kreator</p>
            <h1>Creator Settings</h1>
            <p class="kh-page-subtitle">Atur profil toko, keamanan akun, notifikasi pesanan, dan rekening pencairan.</p>
        </div>
    </div>

    <section class="kh-settings-grid" data-kh-settings>
        <aside class="kh-card" style="padding:12px">
            <nav class="kh-settings-nav" aria-label="Kategori pengaturan kreator">
                <button type="button" class="kh-settings-tab is-active" data-settings-tab="profile">
                    <i data-lucide="user"></i> Profil Kreator
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="payout">
                    <i data-lucide="landmark"></i> Pencairan Dana
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="notifications">
                    <i data-lucide="bell"></i> Notifikasi
                </button>
                <button type="button" class="kh-settings-tab" data-settings-tab="security">
                    <i data-lucide="shield-check"></i> Keamanan
                </button>
            </nav>
        </aside>

        <div>
            <article class="kh-card" data-settings-panel="profile">
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Profil Etalase Kreator</h2>
                </div>
                <form class="kh-form-grid" data-kh-demo-form="Profil kreator berhasil disimpan.">
                    <div class="kh-field">
                        <label for="seller-name">Nama Kreator / Studio</label>
                        <input type="text" id="seller-name" value="{{ auth()->user()->name }}">
                    </div>
                    <div class="kh-field">
                        <label for="seller-email">Email Bisnis</label>
                        <input type="email" id="seller-email" value="{{ auth()->user()->email }}">
                    </div>
                    <div class="kh-field">
                        <label for="seller-specialty">Keahlian Utama</label>
                        <input type="text" id="seller-specialty" value="Brand Identity &amp; UI/UX Design">
                    </div>
                    <div class="kh-field">
                        <label for="seller-city">Domisili</label>
                        <input type="text" id="seller-city" placeholder="Bandung, Indonesia">
                    </div>
                    <div class="kh-field is-full">
                        <label for="seller-bio">Bio Singkat</label>
                        <textarea id="seller-bio" rows="3" placeholder="Jelaskan pengalaman dan gaya karyamu kepada calon klien..."></textarea>
                    </div>
                    <div class="kh-field is-full" style="align-items:flex-end">
                        <button type="submit" class="kh-btn kh-btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </article>

            <article class="kh-card" data-settings-panel="payout" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Rekening Pencairan Dana</h2>
                </div>
                <form class="kh-form-grid" data-kh-demo-form="Rekening pencairan berhasil disimpan.">
                    <div class="kh-field">
                        <label for="payout-bank">Bank / E-Wallet</label>
                        <select id="payout-bank">
                            <option>Bank BCA</option>
                            <option>Bank Mandiri</option>
                            <option>Bank BNI</option>
                            <option>GoPay / OVO</option>
                        </select>
                    </div>
                    <div class="kh-field">
                        <label for="payout-account">Nomor Rekening</label>
                        <input type="text" id="payout-account" placeholder="1234567890">
                    </div>
                    <div class="kh-field is-full">
                        <label for="payout-holder">Nama Pemilik Rekening</label>
                        <input type="text" id="payout-holder" value="{{ auth()->user()->name }}">
                    </div>
                    <div class="kh-field is-full" style="align-items:flex-end">
                        <button type="submit" class="kh-btn kh-btn-primary">Simpan Rekening</button>
                    </div>
                </form>
            </article>

            <article class="kh-card" data-settings-panel="notifications" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Notifikasi Kreator</h2>
                </div>
                <div class="kh-toggle-row">
                    <div>
                        <strong style="font-size:14px">Pesanan Masuk Baru</strong>
                        <p style="margin:3px 0 0;font-size:12px;color:var(--kh-muted)">Terima notifikasi segera setelah pembayaran klien terverifikasi.</p>
                    </div>
                    <label class="kh-switch"><input type="checkbox" checked><span class="kh-switch-slider"></span></label>
                </div>
                <div class="kh-toggle-row">
                    <div>
                        <strong style="font-size:14px">Ulasan Baru dari Klien</strong>
                        <p style="margin:3px 0 0;font-size:12px;color:var(--kh-muted)">Dapatkan pemberitahuan saat klien memberikan rating.</p>
                    </div>
                    <label class="kh-switch"><input type="checkbox" checked><span class="kh-switch-slider"></span></label>
                </div>
            </article>

            <article class="kh-card" data-settings-panel="security" hidden>
                <div class="kh-card-header">
                    <h2 class="kh-card-title">Keamanan Akun</h2>
                </div>
                <form class="kh-form-grid" data-kh-demo-form="Kata sandi kreator berhasil diperbarui.">
                    <div class="kh-field is-full">
                        <label for="seller-curr-pass">Kata Sandi Saat Ini</label>
                        <input type="password" id="seller-curr-pass" required>
                    </div>
                    <div class="kh-field">
                        <label for="seller-new-pass">Kata Sandi Baru</label>
                        <input type="password" id="seller-new-pass" required>
                    </div>
                    <div class="kh-field">
                        <label for="seller-conf-pass">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="seller-conf-pass" required>
                    </div>
                    <div class="kh-field is-full" style="align-items:flex-end">
                        <button type="submit" class="kh-btn kh-btn-primary">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </article>
        </div>
    </section>

    @include('freelancer.partials.listing-modal')
</x-dashboard-shell>
