@extends('layouts.app')

@section('title', 'Page Not Found | Subic Getaway')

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

    <!-- Not found content -->
    <section class="body-section">
        <div class="main-content">
            <article class="content-card">
                <h1 class="page-title">Page not found</h1>
                <p>Sorry, we could not find the page you were looking for. It may have been moved, or the link might be incorrect.</p>
                <p class="read-more"><a href="{{ route('home') }}">Back to home</a></p>
            </article>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
