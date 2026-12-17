@extends('layouts.app')

@section('title', $hotel->name.' | Subic Getaway')
@section('meta_description', $hotel->excerpt(150))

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

    <!-- Hotel details -->
    <section class="body-section">
        <div class="main-content">
            <article class="hotel-article">
                <h1 class="page-title">{{ $hotel->name }}</h1>

                <figure>
                    <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}">
                </figure>

                <p>{{ $hotel->description }}</p>

                @if ($hotel->features->count())
                    <section class="feature-block" aria-label="Hotel features">
                        <h2>Features</h2>
                        <ul>
                            @foreach ($hotel->features as $feature)
                                <li>{{ $feature->title }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <section aria-label="Rooms">
                    <h2>Rooms</h2>
                    <div class="room-list">
                        @forelse ($hotel->rooms as $room)
                            <article class="room-card">
                                <div class="room-media">
                                    <img src="{{ $room->imageUrl() }}" alt="{{ $room->name }}" loading="lazy">
                                </div>
                                <div class="room-body">
                                    <h3>{{ $room->name }}</h3>
                                    <p>{{ $room->description }}</p>
                                    <p class="room-price">Price: {{ $room->formattedPrice() }} per night</p>
                                    <p class="read-more">
                                        <button type="button" class="read-more-btn" data-select-room="{{ $room->id }}">Book this room</button>
                                    </p>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <p>No rooms listed for this hotel yet.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </article>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form', ['selectedHotel' => $hotel->id, 'selectedRoom' => request()->query('room')])
            @include('partials.ads')
        </aside>
    </section>
@endsection
