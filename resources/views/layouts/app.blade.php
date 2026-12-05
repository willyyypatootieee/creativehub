
<nav class="main-navbar">
    <div class="navbar-container">

        <a href="{{ route('home') }}" class="navbar-logo">
            Creative<span>Hub.</span>
        </a>

        <div class="navbar-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Services</a>
            <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
        </div>

        <a href="{{ route('products.index') }}" class="navbar-button">
            Explore Services
        </a>

    </div>
</nav>
