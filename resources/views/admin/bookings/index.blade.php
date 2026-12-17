@extends('layouts.admin')

@section('title', 'Bookings')
@section('heading', 'Bookings')
@section('subheading', 'All booking requests submitted through the public site')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $bookings->total() }} {{ Str::plural('booking', $bookings->total()) }}</h2>
            <p>Review, confirm, or cancel booking requests.</p>
        </div>
    </div>

    <section class="panel">
        <div class="toolbar">
            <div class="filter-tabs">
                <a class="filter-tab {{ $status === '' ? 'active' : '' }}" href="{{ route('admin.bookings.index', array_filter(['q' => $search])) }}">
                    All <span class="count">{{ $counts['all'] }}</span>
                </a>
                <a class="filter-tab {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('admin.bookings.index', array_filter(['status' => 'pending', 'q' => $search])) }}">
                    Pending <span class="count">{{ $counts['pending'] }}</span>
                </a>
                <a class="filter-tab {{ $status === 'confirmed' ? 'active' : '' }}" href="{{ route('admin.bookings.index', array_filter(['status' => 'confirmed', 'q' => $search])) }}">
                    Confirmed <span class="count">{{ $counts['confirmed'] }}</span>
                </a>
                <a class="filter-tab {{ $status === 'cancelled' ? 'active' : '' }}" href="{{ route('admin.bookings.index', array_filter(['status' => 'cancelled', 'q' => $search])) }}">
                    Cancelled <span class="count">{{ $counts['cancelled'] }}</span>
                </a>
            </div>

            <form class="admin-search" method="GET" action="{{ route('admin.bookings.index') }}">
                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Search by guest name or email">
                <button class="btn btn-dark" type="submit">Search</button>
                @if ($search !== '')
                    <a class="btn btn-white" href="{{ route('admin.bookings.index', array_filter(['status' => $status])) }}">Clear</a>
                @endif
            </form>
        </div>

        @if ($bookings->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Guest</th>
                            <th>Hotel / Room</th>
                            <th>Dates</th>
                            <th>Guests</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->name }}</strong>
                                    <small>{{ $booking->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $booking->hotel?->name ?? 'Deleted hotel' }}</strong>
                                    <small>{{ $booking->room?->name ?? 'No room selected' }}</small>
                                </td>
                                <td>
                                    {{ $booking->arrival_date->format('M j, Y') }}
                                    <small>{{ $booking->departure_date->format('M j, Y') }}</small>
                                </td>
                                <td>
                                    {{ $booking->adults }} adult{{ $booking->adults === 1 ? '' : 's' }}
                                    <small>{{ $booking->children }} child{{ $booking->children === 1 ? '' : 'ren' }}</small>
                                </td>
                                <td><span class="{{ $booking->statusClasses() }}">{{ ucfirst($booking->status) }}</span></td>
                                <td class="table-action-cell">
                                    <div class="table-actions">
                                        <a class="table-link" href="{{ route('admin.bookings.show', $booking) }}">View</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="toolbar toolbar--center">
                {{ $bookings->links('pagination.default') }}
            </div>
        @else
            <div class="empty-block empty-block--flush">
                <h3>No bookings found</h3>
                <p>{{ $search !== '' || $status !== '' ? 'Try clearing your filters.' : 'Booking requests from the public site will appear here.' }}</p>
                <a class="btn btn-white" href="{{ route('admin.bookings.index') }}">Clear filters</a>
            </div>
        @endif
    </section>
@endsection













