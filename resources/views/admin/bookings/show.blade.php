@extends('layouts.admin')

@section('title', 'Booking #'.$booking->id)
@section('heading', 'Booking Details')
@section('subheading', 'Request #'.$booking->id.' received '.$booking->created_at->format('M j, Y \a\t g:i A'))

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $booking->name }}</h2>
            <p>
                <span class="{{ $booking->statusClasses() }}">{{ ucfirst($booking->status) }}</span>
                <span class="muted meta-note">Submitted {{ $booking->created_at->diffForHumans() }}</span>
            </p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route('admin.bookings.index') }}">&larr; Back to bookings</a>
        </div>
    </div>

    <div class="detail-grid">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Booking information</h2>
                    <p>Details submitted by the guest.</p>
                </div>
            </div>

            <div class="panel-body">
                <dl class="info-block">
                    <div class="info-row">
                        <dt>Guest name</dt>
                        <dd>{{ $booking->name }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Email</dt>
                        <dd><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></dd>
                    </div>
                    <div class="info-row">
                        <dt>Phone</dt>
                        <dd>{{ $booking->phone ": 'Not provided' }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Preferred contact</dt>
                        <dd>{{ ucfirst($booking->preferred_contact) }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Hotel</dt>
                        <dd>
                            @if ($booking->hotel)
                                <a href="{{ route('admin.hotels.show', $booking->hotel) }}">{{ $booking->hotel->name }}</a>
                            @else
                                <span class="muted">Deleted hotel</span>
                            @endif
                        </dd>
                    </div>
                    <div class="info-row">
                        <dt>Room</dt>
                        <dd>
                            @if ($booking->room)
                                {{ $booking->room->name }} â€” â‚±{{ number_format((float) $booking->room->price, 2) }}/night
                            @else
                                <span class="muted">No room selected</span>
                            @endif
                        </dd>
                    </div>
                    <div class="info-row">
                        <dt>Arrival</dt>
                        <dd>{{ $booking->arrival_date->format('l, F j, Y') }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Departure</dt>
                        <dd>{{ $booking->departure_date->format('l, F j, Y') }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Nights</dt>
                        <dd>{{ $booking->arrival_date->diffInDays($booking->departure_date) }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Guests</dt>
                        <dd>{{ $booking->adults }} adult{{ $booking->adults === 1 ? '' : 's' }}, {{ $booking->children }} child{{ $booking->children === 1 ? '' : 'ren' }}</dd>
                    </div>
                    <div class="info-row">
                        <dt>Notes</dt>
                        <dd>
                            @if ($booking->notes)
                                <div class="notes-box">{{ $booking->notes }}</div>
                            @else
                                <span class="muted">No notes provided.</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </section>

        <div class="stack-sm">
            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Update status</h2>
                        <p>Change how this request is tracked.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="status-form">
                        @csrf
                        @method('PATCH')

                        <select name="status" aria-label="Booking status">
                            @foreach (\App\Models\Booking::STATUSES as $status)
                                <"ption value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</"ption>
                            @endforeach
                        </select>

                        <button class="btn btn-primary btn-sm" type="submit">Save</button>
                    </form>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <div>
                        <h2>Danger zone</h2>
                        <p>Permanently remove this booking.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete booking #{{ $booking->id }} permanently">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" type="submit">Delete booking</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection







