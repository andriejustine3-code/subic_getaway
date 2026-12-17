@extends('layouts.app')

@section('title', 'Subic Getaway | Find your perfect Subic escape')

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

    <!-- Home content -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Subic Bay Freeport Zone</h1>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/subicmap.jpg') }}" alt="Map of Subic Bay" loading="lazy">
                </div>
                <div class="content-column">
                    <p>Subic Getaway is your gateway to discovering the best hotels and resorts around Subic Bay. Once a former U.S. naval base, Subic has transformed into a vibrant destination known for its pristine beaches, lush forests, and exciting attractions. Whether you are planning a relaxing weekend escape or an adventure-filled vacation, Subic offers the perfect mix of comfort and nature.</p>
                    <p>Through Subic Getaway, you can easily explore a curated selection of accommodations, from beachfront resorts to cozy city hotels, all in one convenient platform.</p>
                </div>
            </article>

            <article class="article-card">
                <div class="content-column">
                    <h2>About Subic Bay</h2>
                    <p>Subic Bay Freeport Zone is a coastal haven that blends history, adventure, and relaxation. Visitors can enjoy water sports, jungle tours, wildlife encounters, and duty-free shopping, all within a clean and safe environment.</p>
                    <p>With its scenic views and welcoming community, Subic has become one of the top travel destinations in the Philippines for families, couples, and solo travelers alike.</p>
                </div>
                <div class="media-column">
                    <img src="{{ asset('images/sunset.jpg') }}" alt="Subic Bay sunset" loading="lazy">
                </div>
            </article>

            <article class="article-card">
                <div class="media-column">
                    <img src="{{ asset('images/beachPeople.jpg') }}" alt="Guests enjoying Subic beach" loading="lazy">
                </div>
                <div class="content-column">
                    <h2>Subic Getaway Hotels and Resorts</h2>
                    <p>Finding the right place to stay has never been easier. Subic Getaway showcases trusted hotels and resorts that suit every budget and travel style. Each listing includes essential details, photos, and features to help you make the best choice for your trip.</p>
                    <p class="read-more"><a href="{{ route('hotels.index') }}">Read more</a></p>
                </div>
            </article>

            <section class="featured-list" aria-label="Featured hotels">
                <h2>Featured Hotels</h2>
                @foreach ($hotels as $hotel)
                    <article class="article-card">
                        <div class="media-column">
                            <a href="{{ route('hotels.show', $hotel) }}">
                                <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" loading="lazy">
                            </a>
                        </div>
                        <div class="content-column">
                            <h3>{{ $hotel->name }}</h3>
                            <p>{{ $hotel->excerpt(180) }}</p>
                            <p class="read-more"><a href="{{ route('hotels.show', $hotel) }}">Read more</a></p>
                        </div>
                    </article>
                @endforeach
            </section>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
