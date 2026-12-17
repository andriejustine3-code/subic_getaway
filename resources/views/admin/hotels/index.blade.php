@extends('layouts.admin')

@section('title', 'Hotels')
@section('heading', 'Hotels')
@section('subheading', 'Manage properties, features, amenities, and rooms')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $hotels->total() }} {{ Str::plural('hotel', $hotels->total()) }}</h2>
            <p>Each hotel has its own features, amenities, and room options.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-primary" href="{{ route('admin.hotels.create') }}">+ Add hotel</a>
        </div>
    </div>

    <section class="panel">
        <div class="toolbar">
            <form class="admin-search" method="GET" action="{{ route('admin.hotels.index') }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search hotels by name">
                <button class="btn btn-dark" type="submit">Search</button>
                @if ($search !== '')
                    <a class="btn btn-white" href="{{ route('admin.hotels.index') }}">Clear</a>
                @endif
            </form>
        </div>

        @if ($hotels->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Hotel</th>
                            <th>Rooms</th>
                            <th>Features</th>
                            <th>Amenities</th>
                            <th>Bookings</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hotels as $hotel)
                            <tr>
                                <td>
                                    <strong>{{ $hotel->name }}</strong>
                                    <small>{{ $hotel->hasImage()  ? '': 'Using placeholder image' }}</small>
                                </td>
                                <td><span class="badge badge-neutral">{{ $hotel->rooms_count }}</span></td>
                                <td><span class="badge badge-neutral">{{ $hotel->features_count }}</span></td>
                                <td><span class="badge badge-neutral">{{ $hotel->amenities_count }}</span></td>
                                <td><span class="badge badge-gold">{{ $hotel->bookings_count }}</span></td>
                                <td class="table-action-cell">
                                    <div class="table-actions">
                                        <a class="table-link" href="{{ route('admin.hotels.show', $hotel) }}">View</a>
                                        <a class="table-link" href="{{ route('admin.hotels.edit', $hotel) }}">Edit</a>
                                        <form class="inline-form" method="POST" action="{{ route('admin.hotels.destroy', $hotel) }}" data-confirm="Delete {{ $hotel->name }} and all of its features, amenities, and rooms?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="table-link table-link-danger" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="toolbar toolbar--center">
                {{ $hotels->links('pagination.default') }}
            </div>
        @else
            <div class="empty-block empty-block--flush">
                <h3>No hotels found</h3>
                <p>{{ $search !== ''  ? '': 'Add your first hotel to get started.' }}</p>
                <a class="btn btn-primary" href="{{ route('admin.hotels.create') }}">Add a hotel</a>
            </div>
        @endif
    </section>
@endsection









