@extends('layouts.admin')

@php
    $label = ucfirst($resource['label']);
    $route = 'admin.hotels.'.$resource['relation'];
@endphp

@section('title', 'Edit '.$label)
@section('heading', 'Edit '.$label)
@section('subheading', $hotel->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $item->{$resource['nameField']} }}</h2>
            <p>Update this {{ $resource['label'] }} for {{ $hotel->name }}.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route($route.'.index', $hotel) }}">&larr; Back to {{ Str::plural($resource['label']) }}</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route($route.'.update', [$hotel, $item]) }}" enctype="multipart/form-data" class="admin-form">
                @csrf
                @method('PUT')

                @include('admin.children.form', ['item' => $item])

                <div class="admin-form-actions">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                    <a class="btn btn-white" href="{{ route($route.'.index', $hotel) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection





