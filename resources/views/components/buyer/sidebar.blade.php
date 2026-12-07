@props(['active' => 'overview'])

<aside class="buyer-sidebar" aria-label="Buyer dashboard navigation">
    <a href="#overview" class="buyer-brand">Creative<span>Hub.</span></a>

    <p class="sidebar-label">MENU</p>

    <nav class="buyer-nav">
        <a href="#overview" data-dashboard-tab="overview" @class(['active' => $active === 'overview'])>Overview</a>
        <a href="#listings" data-dashboard-tab="listings" @class(['active' => $active === 'listings'])>My Listings</a>
        <a href="#messages" data-dashboard-tab="messages" @class(['active' => $active === 'messages'])>Messages</a>
        <a href="#reviews" data-dashboard-tab="reviews" @class(['active' => $active === 'reviews'])>Reviews</a>
        <a href="#settings" data-dashboard-tab="settings" @class(['active' => $active === 'settings'])>Settings</a>
    </nav>
</aside>
