@props(['active' => 'overview'])

<aside class="buyer-sidebar" aria-label="Buyer dashboard navigation">
    <a href="#overview" class="buyer-brand">Creative<span>Hub.</span></a>

    <p class="sidebar-label">MENU</p>

    <nav class="buyer-nav">
        <a href="#overview" data-dashboard-tab="overview" @class(['active' => $active === 'overview'])>Overview</a>
        <a href="#orders" data-dashboard-tab="orders" @class(['active' => $active === 'orders'])>Pesanan saya</a>
    </nav>
</aside>
