@extends('layouts.admin')

@php
    $label = ucfirst($resource['label']);
    $plural = ucfirst(Str::plural($resource['label']));
    $route = 'admin.hotels.'.$resource['relation'];
    $nameField = $resource['nameField'];
@endphp

@section('title', $plural)
@section('heading', $plural)
@section('subheading', $hotel->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $plural }} â€” {{ $hotel->name }}</h2>
            <p>Manage the {{ Str::plural($resource['label']) }} shown for this hotel. Images are "ptional.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-primary" href="{{ route($route.'.create', $hotel) }}">+ Add {{ $resource['label'] }}</a>
            <a class="btn btn-white" href="{{ route('admin.hotels.show', $hotel) }}">&larr; Back to hotel</a>
        </div>
    </div>

    <section class="panel">
        @if ($items->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ $label }}</th>
                            @if ($resource['hasPrice'])
                                <th>Price / night</th>
                            @endif
                            <th>Image</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->{$nameField} }}</strong>
                                    <small>{{ Str::limit($item->description, 110) }}</small>
                                </td>
                                @if ($resource['hasPrice'])
                                    <td><strong>â‚±{{ number_format((float) $item->price, 2) }}</strong></td>
                                @endif
                                <td>
                                    <span class="badge {{ $item->hasImage()  ? '': 'badge-neutral' }}">
                                        {{ $item->hasImage()  ? '': ($resource['hasPrice']  ? '': 'None') }}
                                    </span>
                                </td>
                                <td class="table-action-cell">
                                    <div class="table-actions">
                                        <a class="table-link" href="{{ route($route.'.edit', [$hotel, $item]) }}">Edit</a>
                                        <form class="inline-form" method="POST" action="{{ route($route.'.destroy', [$hotel, $item]) }}" data-confirm="Delete the {{ $resource['label'] }} &quot;{{ $item->{$nameField} }}&quot;">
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
                {{ $items->links('pagination.default') }}
            </div>
        @else
            <div class="empty-block empty-block--flush">
                <h3>No {{ Str::plural($resource['label']) }} yet</h3>
                <p>Add the first {{ $resource['label'] }} for this hotel.</p>
                <a class="btn btn-primary" href="{{ route($route.'.create', $hotel) }}">Add {{ $resource['label'] }}</a>
            </div>
        @endif
    </section>
@endsection






