@extends('layouts.app')

@section('title', 'Contact Us | Subic Getaway')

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

    <!-- Contact content -->
    <section class="body-section">
        <div class="main-content">
            <h1 class="page-title">Contact Us</h1>

            <article class="content-card">
                <p>Questions about a hotel or your planned trip? Send us a message and we will get back to you. This is a demo form and does not send real email.</p>

                <form method="POST" action="{{ route('messages.store') }}" class="form-stack contact-form">
                    @csrf

                    @if ($errors->any())
                        <p class="form-alert">Please check the highlighted fields below.</p>
                    @endif

                    <label for="contactName">Your Name</label>
                    <input id="contactName" type="text" name="name" value="{{ old('name') }}" placeholder="Your Name" required>
                    @error('name') <small class="field-error">{{ $message }}</small> @enderror

                    <label for="contactEmail">Email Address</label>
                    <input id="contactEmail" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                    @error('email') <small class="field-error">{{ $message }}</small> @enderror

                    <label for="contactPhone">Phone Number (optional)</label>
                    <input id="contactPhone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+63 900 000 0000">
                    @error('phone') <small class="field-error">{{ $message }}</small> @enderror

                    <label for="contactSubject">Subject (optional)</label>
                    <input id="contactSubject" type="text" name="subject" value="{{ old('subject') }}" placeholder="Booking question, feedback, etc.">
                    @error('subject') <small class="field-error">{{ $message }}</small> @enderror

                    <label for="contactMessage">Message</label>
                    <textarea id="contactMessage" name="message" rows="6" placeholder="Tell us about your trip or question..." required>{{ old('message') }}</textarea>
                    @error('message') <small class="field-error">{{ $message }}</small> @enderror

                    <button class="submit-btn" type="submit">Send Message</button>
                </form>
            </article>

            <section class="content-card" aria-label="Contact details">
                <h2>Contact Details</h2>
                <div class="info-list">
                    <div class="info-item">
                        <h3>Address</h3>
                        <p>Waterfront Road, Subic Bay Freeport Zone, Zambales, Philippines</p>
                    </div>
                    <div class="info-item">
                        <h3>Email</h3>
                        <p><a href="mailto:customer_service@subicgetaway.com">customer_service@subicgetaway.com</a></p>
                    </div>
                    <div class="info-item">
                        <h3>Phone</h3>
                        <p><a href="tel:+639112345123">(+63) 911 234 5123 / 252 - 3335</a></p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="sidebar">
            @include('partials.booking-form')
            @include('partials.ads')
        </aside>
    </section>
@endsection
