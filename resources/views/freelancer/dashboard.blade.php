<x-dashboard-shell role="seller" active="dashboard" title="Dasbor Kreator">
    <div class="kh-seller-dashboard">
        <section class="kh-seller-hero" aria-labelledby="seller-dashboard-title">
            <div class="kh-seller-hero-copy">
                <p class="kh-seller-hero-kicker"><span></span> RUANG KERJA KREATOR</p>
                <h1 id="seller-dashboard-title">Halo, {{ str(auth()->user()->name)->before(' ') }}.</h1>
                <p>Waktunya mengubah ide bagus menjadi karya yang ditemukan orang.</p>
                <div class="kh-seller-hero-actions">
                    <a href="{{ route('freelancer.listings.create') }}" class="kh-seller-hero-primary">
                        <i data-lucide="plus"></i> Buat layanan
                    </a>
                    <a href="{{ route('orders.index') }}" class="kh-seller-hero-secondary">
                        Kelola pesanan <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
            <div class="kh-seller-hero-overview" aria-label="Ringkasan performa">
                <div class="kh-seller-hero-overview-head">
                    <span>RINGKASAN</span>
                    <i data-lucide="sparkles" aria-hidden="true"></i>
                </div>
                <div class="kh-seller-hero-metric">
                    <span>Layanan terbit</span>
                    <strong>{{ $publishedCount }}</strong>
                </div>
                <div class="kh-seller-hero-metric">
                    <span>Pesanan aktif</span>
                    <strong>{{ $activeCount }}</strong>
                </div>
                <div class="kh-seller-hero-metric">
                    <span>Pesanan selesai</span>
                    <strong>{{ $completedCount }}</strong>
                </div>
                <a href="{{ route('freelancer.listings') }}" class="kh-seller-hero-foot">
                    {{ $publishedCount > 0 ? 'Lihat etalase layanan' : 'Mulai isi etalasemu' }}
                    <span aria-hidden="true">↗</span>
                </a>
            </div>
            <span class="kh-seller-hero-decoration" aria-hidden="true"></span>
        </section>

        <div class="kh-seller-dashboard-grid">
            <section class="kh-card kh-seller-panel">
                <div class="kh-card-header">
                    <div>
                        <p class="kh-seller-eyebrow">Aktivitas</p>
                        <h2 class="kh-card-title">Pesanan terbaru</h2>
                    </div>
                    <a class="kh-link" href="{{ route('orders.index') }}">Semua pesanan <span aria-hidden="true">→</span></a>
                </div>

                <div class="kh-seller-filters" data-kh-filter-group data-kh-filter-target="[data-seller-order]" role="group" aria-label="Filter pesanan">
                    <button type="button" class="is-active" data-filter="all" aria-pressed="true">Semua</button>
                    <button type="button" data-filter="in_progress" aria-pressed="false">Dalam proses</button>
                    <button type="button" data-filter="delivered" aria-pressed="false">Terkirim</button>
                    <button type="button" data-filter="revision_requested" aria-pressed="false">Revisi</button>
                    <button type="button" data-filter="completed" aria-pressed="false">Selesai</button>
                    <button type="button" data-filter="disputed" aria-pressed="false">Perhatian</button>
                </div>

                <div class="kh-seller-order-list">
                    @forelse ($orders as $order)
                        @php
                            $workStatus = match ($order->work_status) {
                                'in_progress' => ['Dalam proses', 'is-active'],
                                'delivered' => ['Menunggu konfirmasi', 'is-pending'],
                                'revision_requested' => ['Perlu revisi', 'is-pending'],
                                'completed' => ['Selesai', 'is-paid'],
                                'disputed' => ['Perlu perhatian', 'is-failed'],
                                default => [ucfirst(str_replace('_', ' ', $order->work_status ?? 'baru')), 'is-pending'],
                            };
                        @endphp
                        <article class="kh-seller-order" data-seller-order data-category="{{ $order->work_status }}">
                            <span class="kh-seller-order-icon" aria-hidden="true"><i data-lucide="package-check"></i></span>
                            <div class="kh-seller-order-info">
                                <a href="{{ route('orders.show', $order) }}">{{ $order->service_name }}</a>
                                <span>{{ $order->order_number }} · {{ $order->created_at->format('d M Y') }}</span>
                            </div>
                            <span class="kh-badge {{ $workStatus[1] }}">{{ $workStatus[0] }}</span>
                        </article>
                    @empty
                        <div class="kh-seller-empty">
                            <span class="kh-seller-empty-icon" aria-hidden="true"><i data-lucide="inbox"></i></span>
                            <div>
                                <h3>Belum ada pesanan</h3>
                                <p>Pesanan baru akan muncul di sini setelah pelanggan membayar.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                @if ($orders->isNotEmpty())
                    <p class="kh-seller-filter-empty" data-filter-empty role="status" hidden>Tidak ada pesanan dengan status ini.</p>
                @endif
            </section>

            <section class="kh-card kh-seller-panel">
                <div class="kh-card-header">
                    <div>
                        <p class="kh-seller-eyebrow">Etalase</p>
                        <h2 class="kh-card-title">Layanan terbarumu</h2>
                    </div>
                    <a class="kh-link" href="{{ route('freelancer.listings') }}">Kelola <span aria-hidden="true">→</span></a>
                </div>

                <div class="kh-seller-filters" data-kh-filter-group data-kh-filter-target="[data-seller-listing]" role="group" aria-label="Filter layanan">
                    <button type="button" class="is-active" data-filter="all" aria-pressed="true">Semua</button>
                    <button type="button" data-filter="published" aria-pressed="false">Terbit</button>
                    <button type="button" data-filter="draft" aria-pressed="false">Draf</button>
                    <button type="button" data-filter="paused" aria-pressed="false">Dijeda</button>
                </div>

                <div class="kh-seller-listing-list">
                    @forelse ($listings as $listing)
                        @php
                            $listingStatus = match ($listing->status) {
                                'published' => ['Terbit', 'is-published'],
                                'draft' => ['Draf', 'is-draft'],
                                'paused' => ['Dijeda', 'is-paused'],
                                default => [ucfirst($listing->status), ''],
                            };
                        @endphp
                        <article class="kh-seller-listing" data-seller-listing data-category="{{ $listing->status }}">
                            <span class="kh-seller-listing-icon" aria-hidden="true"><i data-lucide="sparkles"></i></span>
                            <div class="kh-seller-listing-info">
                                <a href="{{ route('freelancer.listings.edit', $listing) }}">{{ $listing->title }}</a>
                                <span>{{ $listing->category }} · Rp{{ number_format($listing->price, 0, ',', '.') }}</span>
                            </div>
                            <span class="kh-seller-listing-status {{ $listingStatus[1] }}">{{ $listingStatus[0] }}</span>
                        </article>
                    @empty
                        <div class="kh-seller-empty">
                            <span class="kh-seller-empty-icon" aria-hidden="true"><i data-lucide="sparkles"></i></span>
                            <div>
                                <h3>Etalasemu masih kosong</h3>
                                <p>Buat layanan pertamamu agar pelanggan bisa menemukannya.</p>
                                <a href="{{ route('freelancer.listings.create') }}">Buat layanan <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    @endforelse
                </div>
                @if ($listings->isNotEmpty())
                    <p class="kh-seller-filter-empty" data-filter-empty role="status" hidden>Tidak ada layanan dengan status ini.</p>
                @endif
            </section>
        </div>
    </div>
</x-dashboard-shell>
