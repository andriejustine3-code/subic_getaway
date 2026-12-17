@php
    $bookingHotels = $hotels ?? $allHotels ?? collect();
    $selectedHotel = $selectedHotel ?? old('hotel_id');
    $selectedRoom = $selectedRoom ?? old('room_id');
@endphp

<!-- Booking form -->
<section class="req-booking" id="booking" aria-label="Request Booking">
    <h2>Request Booking</h2>

    <form method="POST" action="{{ route('bookings.store') }}" class="form-stack">
        @csrf

        @if ($errors->any())
            <p class="form-alert">Please check the highlighted fields below.</p>
        @endif

        <label for="bookingHotel">Hotel</label>
        <select name="hotel_id" id="bookingHotel" required>
            <option value="">Select a hotel</option>
            @foreach ($bookingHotels as $hotel)
                <option value="{{ $hotel->id }}" @selected((string) $selectedHotel === (string) $hotel->id)>{{ $hotel->name }}</option>
            @endforeach
        </select>
        @error('hotel_id') <small class="field-error">{{ $message }}</small> @enderror

        <label for="bookingRoom">Room</label>
        <select name="room_id" id="bookingRoom">
            <option value="">Any room / not sure yet</option>
            @foreach ($bookingHotels as $hotel)
                @foreach ($hotel->rooms as $room)
                    <option value="{{ $room->id }}" data-hotel="{{ $hotel->id }}" @selected((string) $selectedRoom === (string) $room->id)>
                        {{ $room->name }} - {{ $room->formattedPrice() }}/night
                    </option>
                @endforeach
            @endforeach
        </select>
        @error('room_id') <small class="field-error">{{ $message }}</small> @enderror

        <label for="name">Your Name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Your Name" required>
        @error('name') <small class="field-error">{{ $message }}</small> @enderror

        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
        @error('email') <small class="field-error">{{ $message }}</small> @enderror

        <label for="phone">Phone Number (optional)</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="+63 900 000 0000">
        @error('phone') <small class="field-error">{{ $message }}</small> @enderror

        <label for="arrival">Date of Arrival</label>
        <input id="arrival" type="date" name="arrival_date" value="{{ old('arrival_date') }}" min="{{ date('Y-m-d') }}" required>
        @error('arrival_date') <small class="field-error">{{ $message }}</small> @enderror

        <label for="departure">Date of Departure</label>
        <input id="departure" type="date" name="departure_date" value="{{ old('departure_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
        @error('departure_date') <small class="field-error">{{ $message }}</small> @enderror

        <fieldset>
            <legend>No. of Persons:</legend>
            <label for="adults">Adults</label>
            <input type="number" id="adults" name="adults" value="{{ old('adults', 1) }}" placeholder="Adults" min="1" max="30" required>
            @error('adults') <small class="field-error">{{ $message }}</small> @enderror

            <label for="children">Children</label>
            <input type="number" id="children" name="children" value="{{ old('children', 0) }}" placeholder="Children" min="0" max="30">
            @error('children') <small class="field-error">{{ $message }}</small> @enderror
        </fieldset>

        <label for="prefContact">Preferred Contact</label>
        <select name="preferred_contact" id="prefContact" required>
            <option value="email" @selected(old('preferred_contact', 'email') === 'email')>Email</option>
            <option value="phone" @selected(old('preferred_contact') === 'phone')>Phone Number</option>
        </select>
        @error('preferred_contact') <small class="field-error">{{ $message }}</small> @enderror

        <label for="notes">Notes (optional)</label>
        <textarea id="notes" name="notes" rows="3" placeholder="Special requests or notes">{{ old('notes') }}</textarea>
        @error('notes') <small class="field-error">{{ $message }}</small> @enderror

        <button class="submit-btn" type="submit">Submit</button>
        <p class="field-note">This is a demo form. No real reservation is made.</p>
    </form>
</section>
