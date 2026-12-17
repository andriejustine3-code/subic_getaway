@extends('layouts.app')

@section('title', 'Hotels & Resorts | Subic Getaway')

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

    <!-- Hotels listing -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Subic Getaway Hotels and Resorts</h1>

            @if ($hotels->count())
                @foreach ($hotels as $hotel)
                    <article class="article-card">
                        <div class="media-column">
                            <a href="{{ route('hotels.show', $hotel) }}">
                                <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" loading="lazy">
                            </a>
                        </div>
                        <div class="content-column">
                            <h2>{{ $hotel->name }}</h2>
                            <p>{{ $hotel->excerpt(260) }}</p>
                            <p class="read-more"><a href="{{ route('hotels.show', $hotel) }}">Read more</a></p>
                        </div>
                    </article>
                @endforeach

                <div class="pagination-wrap">
                    {{ $hotels->links('pagination.default') }}
                </div>
            @else
                <div class="empty-state">
                    <h2>No hotels found</h2>
                    <p>There are no hotels to show right now.</p>
                </div>
            @endif
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
