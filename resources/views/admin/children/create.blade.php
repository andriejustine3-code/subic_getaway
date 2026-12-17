@extends('layouts.admin')

@php
    $label = ucfirst($resource['label']);
    $route = 'admin.hotels.'.$resource['relation'];
@endphp

@section('title', 'Add '.$label)
@section('heading', 'Add '.$label)
@section('subheading', $hotel->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>New {{ $label }}</h2>
            <p>Add {{ $resource['label'] }} details for {{ $hotel->name }}.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route($route.'.index', $hotel) }}">&larr; Back to {{ Str::plural($resource['label']) }}</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route($route.'.store', $hotel) }}" enctype="multipart/form-data" class="admin-form">
                @csrf
                @include('admin.children.form')

                <div class="admin-form-actions">
                    <button class="btn btn-primary" type="submit">Save {{ $resource['label'] }}</button>
                    <a class="btn btn-white" href="{{ route($route.'.index', $hotel) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection





