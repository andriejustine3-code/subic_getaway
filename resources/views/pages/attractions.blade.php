@extends('layouts.app')

@section('title', 'Attractions | Subic Getaway')
@section('meta_description', 'Explore Subic attractions and local destinations around Subic Bay.')

@section('content')
    <!-- Hero carousel -->
    <section class="hero-img" aria-label="Featured Images">
        <img class="hero" data-hero-image src="{{ asset('slides/1.jpg') }}" data-slides="{{ collect(range(1, 5))->map(fn ($i) => asset('slides/'.$i.'.jpg'))->implode(',') }}" alt="Featured Image">
        <div class="hero-controls">
            <button class="hero-btn hero-btn-prev" type="button" data-hero-prev aria-label="Previous slide">
                <img src="{{ asset('images/arrow_back.svg') }}" alt="">
            </button>
            <button class="hero-btn hero-btn-next" type="button" data-hero-next aria-label="Next slide">
                <img src="{{ asset('images/arrow_forward.svg') }}" alt="">
            </button>
        </div>
    </section>

    <!-- Attractions content -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Subic Attractions</h1>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/zoobic.jpg') }}" alt="Zoobic Safari" loading="lazy">
                </div>
                <div class="content-column">
                    <h2>Zoobic Safari</h2>
                    <p>Discover the wild side of Subic at Zoobic Safari, a 25-hectare adventure park where you can come face-to-face with tigers, feed exotic animals, and explore lush forest trails. It is a thrilling experience that brings you closer to nature and the incredible wildlife of the Philippines.</p>
                    <p class="read-more"><a href="{{ route('hotels.index') }}">Read more</a></p>
                </div>
            </article>

            <article class="article-card">
                <div class="content-column">
                    <h2>Ocean Adventure</h2>
                    <p>Dive into fun at Ocean Adventure, Subic&apos;s premier marine theme park. Watch dolphins and sea lions perform amazing tricks, learn about marine conservation, and enjoy interactive exhibits perfect for families and ocean lovers of all ages.</p>
                    <p class="read-more"><a href="{{ route('hotels.index') }}">Read more</a></p>
                </div>
                <div class="media-column">
                    <img src="{{ asset('images/ocean.jpg') }}" alt="Ocean Adventure" loading="lazy">
                </div>
            </article>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/inflatable.jpg') }}" alt="Inflatable Island" loading="lazy">
                </div>
                <div class="content-column">
                    <h2>Inflatable Island</h2>
                    <p>Bounce, slide, and splash your way through Inflatable Island, the biggest floating playground in Asia. With colorful slides, obstacle courses, and swings on water, it is the ultimate spot for fun, laughter, and unforgettable beach memories.</p>
                    <p class="read-more"><a href="{{ route('hotels.index') }}">Read more</a></p>
                </div>
            </article>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
