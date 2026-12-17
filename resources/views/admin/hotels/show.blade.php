@extends('layouts.admin')

@section('title', $hotel->name)
@section('heading', 'Hotel Details')
@section('subheading', $hotel->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $hotel->name }}</h2>
            <p>Manage this property's content and view its bookings.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route('hotels.show', $hotel) }}" target="_blank" rel="noopener">View on site &nearr;</a>
            <a class="btn btn-dark" href="{{ route('admin.hotels.edit', $hotel) }}">Edit hotel</a>
            <a class="btn btn-white" href="{{ route('admin.hotels.index') }}">&larr; All hotels</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <div class="detail-media">
                <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}">
            </div>

            <div class="detail-meta">
                <div><strong>{{ $hotel->rooms->count() }}</strong><span>Rooms</span></div>
                <div><strong>{{ $hotel->features->count() }}</strong><span>Features</span></div>
                <div><strong>{{ $hotel->amenities->count() }}</strong><span>Amenities</span></div>
                <div><strong>{{ $hotel->bookings->count() }}</strong><span>Bookings</span></div>
            </div>

            <p class="detail-copy">{{ $hotel->description }}</p>
        </div>
    </section>

    <div class="admin-grid-2">
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Features</h2>
                    <p>Special things about this hotel.</p>
                </div>
                <a class="btn btn-outline btn-sm" href="{{ route('admin.hotels.features.index', $hotel) }}">Manage</a>
            </div>

            @if ($hotel->features->count())
                <ul class="mini-list mini-list--padded">
                    @foreach ($hotel->features as $feature)
                        <li>
                            @if ($feature->hasImage())
                                <img class="mini-thumb" src="{{ $feature->imageUrl() }}" alt="">
                            @endif
                            <div>
                                <strong>{{ $feature->title }}</strong>
                                <small>{{ Str::limit($feature->description, 90) }}</small>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="panel-empty">No features yet. <a class="table-link" href="{{ route('admin.hotels.features.create', $hotel) }}">Add one</a></div>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2>Amenities</h2>
                    <p>Everyday guest comforts.</p>
                </div>
                <a class="btn btn-outline btn-sm" href="{{ route('admin.hotels.amenities.index', $hotel) }}">Manage</a>
            </div>

            @if ($hotel->amenities->count())
                <ul class="mini-list mini-list--padded">
                    @foreach ($hotel->amenities as $amenity)
                        <li>
                            @if ($amenity->hasImage())
                                <img class="mini-thumb" src="{{ $amenity->imageUrl() }}" alt="">
                            @endif
                            <div>
                                <strong>{{ $amenity->title }}</strong>
                                <small>{{ Str::limit($amenity->description, 90) }}</small>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="panel-empty">No amenities yet. <a class="table-link" href="{{ route('admin.hotels.amenities.create', $hotel) }}">Add one</a></div>
            @endif
        </section>
    </div>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Rooms</h2>
                <p>Room options and nightly rates.</p>
            </div>
            <div class="admin-actions">
                <a class="btn btn-white btn-sm" href="{{ route('admin.hotels.rooms.create', $hotel) }}">+ Add room</a>
                <a class="btn btn-outline btn-sm" href="{{ route('admin.hotels.rooms.index', $hotel) }}">Manage rooms</a>
            </div>
        </div>

        @if ($hotel->rooms->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Room</th>
                            <th>Price / night</th>
                            <th>Image</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hotel->rooms as $room)
                            <tr>
                                <td>
                                    <strong>{{ $room->name }}</strong>
                                    <small>{{ Str::limit($room->description, 70) }}</small>
                                </td>
                                <td><strong>â‚±{{ number_format((float) $room->price, 2) }}</strong></td>
                                <td>
                                    <span class="badge {{ $room->hasImage()  ? '': 'badge-neutral' }}">
                                        {{ $room->hasImage()  ? '': 'Placeholder' }}
                                    </span>
                                </td>
                                <td class="table-action-cell">
                                    <div class="table-actions">
                                        <a class="table-link" href="{{ route('admin.hotels.rooms.edit', [$hotel, $room]) }}">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="panel-empty">No rooms yet.</div>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Recent bookings</h2>
                <p>Booking requests for this hotel.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="{{ route('admin.bookings.index', ['q' => $hotel->name]) }}">All bookings</a>
        </div>

        @if ($hotel->bookings->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Room</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hotel->bookings->sortByDesc('created_at')->take(8) as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->name }}</strong>
                                    <small>{{ $booking->email }}</small>
                                </td>
                                <td>{{ $booking->room?->name ?? 'No room selected' }}</td>
                                <td>
                                    {{ $booking->arrival_date->format('M j') }} â€“ {{ $booking->departure_date->format('M j, Y') }}
                                </td>
                                <td><span class="{{ $booking->statusClasses() }}">{{ ucfirst($booking->status) }}</span></td>
                                <td class="table-action-cell">
                                    <a class="table-link" href="{{ route('admin.bookings.show', $booking) }}">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="panel-empty">No bookings for this hotel yet.</div>
        @endif
    </section>
@endsection







