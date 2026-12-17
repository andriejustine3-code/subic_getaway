<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Subic Getaway')</title>
    <meta name="description" content="@yield('meta_description', 'Subic Getaway is a demo travel website for Subic Bay built with Laravel and PostgreSQL.')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <!-- Site header -->
    <header class="web-header" id="siteHeader">
        <div class="mobile-view">
            <a class="header-logo" href="{{ route('home') }}" aria-label="Subic Getaway home">
                <img src="{{ asset('images/logo.png') }}" alt="Subic Getaway logo">
            </a>
            <button class="menu" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="headerNav">
                <img class="menu-icon" src="{{ asset('images/menuBtn.svg') }}" data-menu-src="{{ asset('images/menuBtn.svg') }}" data-close-src="{{ asset('images/closeBtn.svg') }}" alt="" aria-hidden="true">
            </button>
        </div>

        <nav class="header-nav" id="headerNav" aria-label="Main navigation">
            <ul>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                <li><a href="{{ route('hotels.index') }}" class="{{ request()->routeIs('hotels.*') ? 'active' : '' }}">Hotels &amp; Restaurants</a></li>
                <li><a href="{{ route('attractions') }}" class="{{ request()->routeIs('attractions') ? 'active' : '' }}">Attractions</a></li>
                <li><a href="{{ route('news') }}" class="{{ request()->routeIs('news') ? 'active' : '' }}">News &amp; Events</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    @include('partials.flash')

    <!-- Page content -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Site footer -->
    <footer class="site-footer">
        <nav class="footer-nav" aria-label="Footer navigation">
            <ul>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('hotels.index') }}">Hotels &amp; Restaurants</a></li>
                <li><a href="{{ route('attractions') }}">Attractions</a></li>
                <li><a href="{{ route('news') }}">News &amp; Events</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </nav>

        <section class="footer-bottom" aria-label="Company information">
            <p>&copy; {{ date('Y') }} COMTEQ Computer &amp; Business College</p>
            <address>
                <a href="mailto:customer_service@subicgetaway.com">customer_service@subicgetaway.com</a><br>
                <a href="tel:+639112345123">(+63) 911 234 5123 / 252 - 3335</a>
            </address>
        </section>

        <section class="social-media" aria-label="Social media links">
            <h2>Follow Us</h2>
            <ul class="social-links">
                <li><a href="https://facebook.com" aria-label="Facebook"><img src="{{ asset('images/facebook.svg') }}" alt=""><span>Facebook</span></a></li>
                <li><a href="https://twitter.com" aria-label="Twitter"><img src="{{ asset('images/twitter.svg') }}" alt=""><span>Twitter</span></a></li>
                <li><a href="https://instagram.com" aria-label="Instagram"><img src="{{ asset('images/instagram.svg') }}" alt=""><span>Instagram</span></a></li>
                <li><a href="https://linkedin.com" aria-label="LinkedIn"><img src="{{ asset('images/linkedin.svg') }}" alt=""><span>LinkedIn</span></a></li>
            </ul>
        </section>

        <p class="disclaimer">This website is for educational purposes only. Most or all content is fictional and should not be used for travel planning, bookings, or payments.</p>
    </footer>

    <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
