@props(['active' => 'overview'])

<aside class="buyer-sidebar" aria-label="Navigasi dasbor pembeli">
    <a href="#overview" class="buyer-brand">Kreatif<span>Hub.</span></a>

    <p class="sidebar-label">MENU</p>

    <nav class="buyer-nav">
        <a href="#overview" data-dashboard-tab="overview" @class(['active' => $active === 'overview'])>Ringkasan</a>
        <a href="#orders" data-dashboard-tab="orders" @class(['active' => $active === 'orders'])>Pesanan Saya</a>
        <a href="#messages" data-dashboard-tab="messages" @class(['active' => $active === 'messages'])>Pesan</a>
        <a href="#reviews" data-dashboard-tab="reviews" @class(['active' => $active === 'reviews'])>Ulasan</a>
        <a href="#settings" data-dashboard-tab="settings" @class(['active' => $active === 'settings'])>Pengaturan</a>
    </nav>
</aside>
