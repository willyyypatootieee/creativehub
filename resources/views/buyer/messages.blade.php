<x-dashboard-shell
    role="buyer"
    active="messages"
    title="Messages | KreatifHub"
    cta-label="Jelajahi layanan"
    :cta-href="route('products.index')"
>
    <div class="kh-page-head">
        <div>
            <p class="kh-kicker">Dasbor Pembeli</p>
            <h1>Messages</h1>
            <p class="kh-page-subtitle">Diskusikan brief, revisi, dan progres pekerjaan langsung dengan kreator.</p>
        </div>
    </div>

    <section class="kh-chat-layout" data-kh-chat>
        <div class="kh-chat-sidebar">
            <div class="kh-chat-sidebar-head">
                <div class="kh-search-box" style="width:100%">
                    <i data-lucide="search"></i>
                    <input type="search" placeholder="Cari percakapan..." aria-label="Cari percakapan">
                </div>
            </div>
            <div class="kh-chat-threads">
                @foreach ([
                    ['name' => 'Creative Studio', 'role' => 'Brand Identity & Logo Kit', 'preview' => 'Halo! Draft konsep logo pertama sudah siap, apakah warna utamanya sudah sesuai brief?', 'time' => '09:20', 'initials' => 'CS', 'unread' => true, 'active' => true],
                    ['name' => 'Motion Creator', 'role' => 'Reels & Motion Video Edit', 'preview' => 'Terima kasih sudah mengirim materi video. Kami mulai proses color grading hari ini.', 'time' => 'Kemarin', 'initials' => 'MC', 'unread' => true, 'active' => false],
                    ['name' => 'Nadia Studio', 'role' => 'UI/UX Landing Page Design', 'preview' => 'Link prototype Figma sudah saya perbarui sesuai catatan revisi kemarin.', 'time' => '2 hari lalu', 'initials' => 'NS', 'unread' => false, 'active' => false],
                    ['name' => 'Arka Copywriting', 'role' => 'Product Copy & Tagline', 'preview' => 'Berikut 5 opsi headline untuk halaman utama kampanye bulan ini.', 'time' => '5 hari lalu', 'initials' => 'AC', 'unread' => false, 'active' => false],
                ] as $thread)
                    <button
                        type="button"
                        @class(['kh-chat-thread-btn', 'is-active' => $thread['active']])
                        data-chat-thread
                        data-chat-name="{{ $thread['name'] }}"
                        data-chat-role="{{ $thread['role'] }}"
                        data-chat-preview="{{ $thread['preview'] }}"
                        data-chat-time="{{ $thread['time'] }}"
                    >
                        <div class="kh-msg-avatar">
                            {{ $thread['initials'] }}
                            @if ($thread['unread'])
                                <span class="kh-unread-dot"></span>
                            @endif
                        </div>
                        <div class="kh-mini-msg-body">
                            <strong>{{ $thread['name'] }}</strong>
                            <p>{{ $thread['preview'] }}</p>
                        </div>
                        <span class="kh-mini-msg-time">{{ $thread['time'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="kh-chat-main">
            <div class="kh-chat-main-head">
                <div style="display:flex;align-items:center;gap:12px">
                    <button type="button" class="kh-chat-back-btn" data-chat-back aria-label="Kembali ke daftar pesan">
                        <i data-lucide="arrow-left" style="width:16px;height:16px"></i>
                    </button>
                    <div>
                        <strong data-chat-active-name>Creative Studio</strong>
                        <div style="font-size:12px;color:var(--kh-muted)" data-chat-active-role>Brand Identity &amp; Logo Kit</div>
                    </div>
                </div>
                <span class="kh-badge is-paid">Online</span>
            </div>

            <div class="kh-chat-messages" data-chat-messages>
                <div class="kh-bubble is-incoming">
                    Halo! Draft konsep logo pertama sudah siap, apakah warna utamanya sudah sesuai brief?
                    <span class="kh-bubble-time">09:20</span>
                </div>
                <div class="kh-bubble is-outgoing">
                    Sudah oke banget! Boleh kirimkan versi monokrom juga untuk preview kemasan?
                    <span class="kh-bubble-time">09:24</span>
                </div>
                <div class="kh-bubble is-incoming">
                    Siap, saya siapkan dalam format SVG dan PNG resolusi tinggi ya.
                    <span class="kh-bubble-time">09:26</span>
                </div>
            </div>

            <form class="kh-chat-composer" data-chat-form>
                <input type="text" placeholder="Tulis pesan untuk kreator..." data-chat-input required>
                <button type="submit" class="kh-btn kh-btn-primary">
                    <i data-lucide="send"></i>
                    <span class="kh-topbar-cta-text">Kirim</span>
                </button>
            </form>
        </div>
    </section>
</x-dashboard-shell>
