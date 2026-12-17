@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'An overview of the Subic Getaway demo site')

@section('content')
    <section class="stat-grid">
        <article class="stat-card">
            <span class="stat-icon stat-icon-navy">H</span>
            <div>
                <strong>{{ $stats['hotels'] }}</strong>
                <span>Hotels</span>
            </div>
            <a href="{{ route('admin.hotels.index') }}">Manage &rarr;</a>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-gold">R</span>
            <div>
                <strong>{{ $stats['rooms'] }}</strong>
                <span>Rooms</span>
            </div>
            <a href="{{ route('admin.hotels.index') }}">Manage &rarr;</a>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-blue">B</span>
            <div>
                <strong>{{ $stats['bookings'] }}</strong>
                <span>Bookings</span>
            </div>
            <a href="{{ route('admin.bookings.index') }}">View all &rarr;</a>
        </article>
        <article class="stat-card">
            <span class="stat-icon stat-icon-rose">M</span>
            <div>
                <strong>{{ $stats['unread_messages'] }}</strong>
                <span>Unread messages</span>
            </div>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}">Open inbox &rarr;</a>
        </article>
    </section>

    <section class="admin-grid-2">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Recent bookings</h2>
                    <p>Latest booking requests from the public site.</p>
                </div>
                <a class="btn btn-outline btn-sm" href="{{ route('admin.bookings.index') }}">All bookings</a>
            </div>

            @if ($recentBookings->count())
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Hotel / Room</th>
                                <th>Dates</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td>
                                        <strong>{{ $booking->name }}</strong>
                                        <small>{{ $booking->email }}</small>
                                    </td>
                                    <td>
                                        {{ $booking->hotel?->name ?? 'Deleted hotel' }}
                                        <small>{{ $booking->room?->name ?? 'No room selected' }}</small>
                                    </td>
                                    <td>
                                        {{ $booking->arrival_date->format('M j') }} - {{ $booking->departure_date->format('M j, Y') }}
                                        <small>{{ $booking->adults }} adult(s), {{ $booking->children }} child(ren)</small>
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
                <div class="panel-empty">No bookings yet.</div>
            @endif
        </div>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Latest messages</h2>
                    <p>Visitor inquiries from the contact page.</p>
                </div>
                <a class="btn btn-outline btn-sm" href="{{ route('admin.messages.index') }}">Inbox</a>
            </div>

            @if ($recentMessages->count())
                <ul class="message-list">
                    @foreach ($recentMessages as $message)
                        <li class="{{ $message->is_read ? '' : 'is-unread' }}">
                            <div class="message-list-main">
                                <div>
                                    <strong>{{ $message->name }}</strong>
                                    @unless ($message->is_read)
                                        <span class="unread-dot" title="Unread"></span>
                                    @endunless
                                    <small>{{ $message->subject ?: 'General inquiry' }} &middot; {{ $message->created_at->diffForHumans() }}</small>
                                </div>
                                <p>{{ Str::limit($message->message, 90) }}</p>
                            </div>
                            <a class="table-link" href="{{ route('admin.messages.show', $message) }}">Read</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="panel-empty">No messages yet.</div>
            @endif
        </div>
    </section>

    <section class="panel quick-panel">
        <div class="panel-head">
            <div>
                <h2>Quick actions</h2>
                <p>Common tasks for managing the site.</p>
            </div>
        </div>
        <div class="quick-actions">
            <a class="quick-action" href="{{ route('admin.hotels.create') }}">
                <span class="quick-icon">+</span>
                <span><strong>Add a hotel</strong><small>Create a new property listing</small></span>
            </a>
            <a class="quick-action" href="{{ route('admin.hotels.index') }}">
                <span class="quick-icon">H</span>
                <span><strong>Manage hotels</strong><small>Features, amenities, and rooms</small></span>
            </a>
            <a class="quick-action" href="{{ route('admin.bookings.index', ['status' => 'pending']) }}">
                <span class="quick-icon">B</span>
                <span><strong>Review bookings</strong><small>See requests awaiting confirmation</small></span>
            </a>
            <a class="quick-action" href="{{ route('admin.messages.index', ['filter' => 'unread']) }}">
                <span class="quick-icon">M</span>
                <span><strong>Read messages</strong><small>Respond to visitor inquiries</small></span>
            </a>
        </div>
    </section>
@endsection














