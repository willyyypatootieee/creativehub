<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Services Catalog | CreativeHub</title>

    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
</head>
<body>

    {{-- NAVBAR --}}
    <header class="navbar">
        <a href="/" class="logo">
            creative<span>hub.</span>
        </a>

        <nav class="nav-links">
            <a href="/">Home</a>
            <a href="/services" class="active">Services</a>
            <a href="#categories">Categories</a>
        </nav>

        <a href="#categories" class="nav-button">
            Explore Services
        </a>
    </header>


    {{-- HERO SECTION --}}
    <main>

        <section class="catalog-hero">

            <div class="hero-content">

                <span class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    CREATIVEHUB MARKETPLACE
                </span>

                <h1>
                    Find the right<br>
                    <span>creative service.</span>
                </h1>

                <p>
                    Temukan berbagai layanan kreatif dari para freelancer
                    berbakat. Cari keahlian yang kamu butuhkan dan wujudkan
                    ide menjadi karya.
                </p>

                <a href="#categories" class="hero-button">
                    Explore Categories
                    <span>↗</span>
                </a>

            </div>

            <div class="hero-decoration">
                <div class="decoration-card card-one">
                    <span>01</span>
                    <strong>Design</strong>
                </div>

                <div class="decoration-card card-two">
                    <span>02</span>
                    <strong>Creative</strong>
                </div>

                <div class="decoration-card card-three">
                    <span>03</span>
                    <strong>Digital</strong>
                </div>
            </div>

        </section>


        {{-- SERVICES CATALOG --}}
        <section class="catalog-section" id="categories">

            <div class="section-heading">

                <div>
                    <span class="section-label">ACTIVATION</span>

                    <h2>Services Catalog<span>.</span></h2>

                    <p>
                        Explore services and find the perfect talent
                        for your next project.
                    </p>
                </div>

                <div class="catalog-count">
                    <strong>06</strong>
                    <span>Categories available</span>
                </div>

            </div>


            {{-- SEARCH --}}
            <div class="search-wrapper">

                <div class="search-box">
                    <span class="search-icon">⌕</span>

                    <input
                        type="text"
                        id="searchCategory"
                        placeholder="Search creative services..."
                    >

                    <span class="search-shortcut">SEARCH</span>
                </div>

            </div>


            {{-- CATEGORY CARDS --}}
            @php
                $categories = [
                    [
                        'number' => '01',
                        'name' => 'Video Editing',
                        'description' => 'Professional video editing for your creative projects.',
                        'icon' => '▶',
                        'color' => 'blue'
                    ],
                    [
                        'number' => '02',
                        'name' => 'Design Graphics',
                        'description' => 'Visual designs that communicate your ideas.',
                        'icon' => '✳',
                        'color' => 'pink'
                    ],
                    [
                        'number' => '03',
                        'name' => 'Logo Design',
                        'description' => 'Unique brand identities and memorable logos.',
                        'icon' => '◈',
                        'color' => 'purple'
                    ],
                    [
                        'number' => '04',
                        'name' => 'Motion Graphics',
                        'description' => 'Bring your visual stories to life with motion.',
                        'icon' => '◉',
                        'color' => 'orange'
                    ],
                    [
                        'number' => '05',
                        'name' => 'Web Development',
                        'description' => 'Modern websites built for your business.',
                        'icon' => '</>',
                        'color' => 'green'
                    ],
                    [
                        'number' => '06',
                        'name' => 'Copy Writing',
                        'description' => 'Engaging words for brands and businesses.',
                        'icon' => 'Aa',
                        'color' => 'yellow'
                    ],
                ];
            @endphp

            <div class="category-grid" id="categoryGrid">

                @foreach ($categories as $category)

                    <article
                        class="category-card"
                        data-search="{{ strtolower($category['name']) }}"
                    >

                        <div class="card-top">

                            <span class="category-number">
                                {{ $category['number'] }}
                            </span>

                            <div class="category-icon {{ $category['color'] }}">
                                {{ $category['icon'] }}
                            </div>

                        </div>

                        <div class="card-content">

                            <h3>{{ $category['name'] }}</h3>

                            <p>{{ $category['description'] }}</p>

                        </div>

                        <div class="card-bottom">

                            <span>Explore category</span>

                            <span class="arrow-icon">↗</span>

                        </div>

                    </article>

                @endforeach

            </div>

            <div id="emptyMessage" class="empty-message" hidden>
                <h3>Category not found.</h3>
                <p>Try searching with another keyword.</p>
            </div>

        </section>


        {{-- CALL TO ACTION --}}
        <section class="seller-banner">

            <div>
                <span class="section-label">FOR CREATORS</span>

                <h2>
                    Have a skill?<br>
                    Turn it into an opportunity.
                </h2>

                <p>
                    Bagikan keahlianmu dan mulai tawarkan jasa
                    kepada lebih banyak orang melalui CreativeHub.
                </p>
            </div>

            <a href="#categories" class="seller-button">
                Become a Seller ↗
            </a>

        </section>

    </main>


    {{-- FOOTER --}}
    <footer class="footer">

        <a href="/" class="logo">
            creative<span>hub.</span>
        </a>

        <p>
            © {{ date('Y') }} CreativeHub.
            Connecting creativity with opportunity.
        </p>

    </footer>


    {{-- SEARCH SCRIPT --}}
    <script>
        const searchInput = document.getElementById('searchCategory');
        const categoryCards = document.querySelectorAll('.category-card');
        const emptyMessage = document.getElementById('emptyMessage');

        searchInput.addEventListener('input', function () {

            const keyword = this.value.toLowerCase().trim();

            let visibleCount = 0;

            categoryCards.forEach(function (card) {

                const categoryName = card.dataset.search;

                const isMatch = categoryName.includes(keyword);

                card.style.display = isMatch ? 'flex' : 'none';

                if (isMatch) {
                    visibleCount++;
                }

            });

            emptyMessage.hidden = visibleCount !== 0;

        });
    </script>

</body>
</html>