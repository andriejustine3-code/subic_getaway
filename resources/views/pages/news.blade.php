@extends('layouts.app')

@section('title', 'News & Events | Subic Getaway')
@section('meta_description', 'Read Subic travel stories, updates, and event highlights.')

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

    <!-- News content -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Subic Latest News and Happenings</h1>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/sunset.jpg') }}" alt="Subic summer travel" loading="lazy">
                </div>
                <div class="content-column">
                    <h2>Experience the Best of Subic This Summer</h2>
                    <p>Discover the latest happenings around Subic Bay, from beach festivals and food fairs to outdoor adventures and hotel promos. There is always something new to explore, making every visit to Subic a fresh and unforgettable experience.</p>
                </div>
            </article>

            <article class="article-card">
                <div class="content-column">
                    <h2>Where to Eat in Subic: A Food Lover&apos;s Guide</h2>
                    <p>From seaside grills to cozy cafes, Subic&apos;s growing food scene offers a delightful mix of local and international flavors. Discover must-try dishes and hidden dining spots that make every meal in Subic a memorable part of your getaway.</p>
                </div>
                <div class="media-column">
                    <img src="{{ asset('images/steak.jpg') }}" alt="Food in Subic" loading="lazy">
                </div>
            </article>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/sunset.jpg') }}" alt="Ironman 70.3 in Subic" loading="lazy">
                </div>
                <div class="content-column">
                    <h2>Ironman 70.3 Returns to Subic Bay</h2>
                    <p>Subic Bay once again hosted the Ironman 70.3 triathlon, drawing athletes and spectators from across the globe. The event showcased not only endurance and sportsmanship but also the scenic beauty and world-class facilities that make Subic a premier destination for international competitions.</p>
                </div>
            </article>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
