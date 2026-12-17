@extends('layouts.app')

@section('title', 'About Us | Subic Getaway')
@section('meta_description', 'Learn about Subic Getaway and the history of the Subic Bay Freeport Zone.')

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

    <!-- About content -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Subic Getaway</h1>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/sunset.jpg') }}" alt="Sunset over Subic Bay" loading="lazy">
                </div>
                <div class="content-column">
                    <p>Subic Bay Freeport Zone is where natural beauty, adventure, and history come together. Once a former U.S. naval base, it has transformed into one of the Philippines&apos; most vibrant destinations. Known for its pristine beaches, lush forests, and diverse attractions, Subic offers the perfect mix of relaxation and excitement for every traveler.</p>
                    <p>At Subic Getaway, we make it easy for you to discover the best hotels and resorts around the bay. Our platform brings together a curated selection of accommodations, from beachfront escapes to cozy city stays, so you can find the perfect place that fits your style and budget.</p>
                    <p>Whether you are visiting for a quick weekend retreat or a long-awaited vacation, Subic Getaway is your trusted companion in planning a memorable and hassle-free experience.</p>
                </div>
            </article>

            <article class="article-card">
                <div class="content-column">
                    <h2>About Subic Bay</h2>
                    <p>Subic Bay&apos;s story began as a Spanish naval station in the late 1800s before becoming one of the largest U.S. military bases in Asia. When the base was turned over to the Philippines in 1992, the area was reborn as the Subic Bay Freeport Zone, a model of transformation and progress.</p>
                    <p>Today, Subic stands as a symbol of renewal, blending its historical roots with modern attractions, eco-tourism, and world-class leisure destinations. From historical landmarks and wildlife parks to water adventures and duty-free shopping, Subic continues to welcome visitors from around the world with its unique charm and warm hospitality.</p>
                </div>
                <div class="media-column">
                    <img src="{{ asset('images/yacht.jpg') }}" alt="Yacht at Subic Bay" loading="lazy">
                </div>
            </article>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
