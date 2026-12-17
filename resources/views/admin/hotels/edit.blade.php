@extends('layouts.admin')

@section('title', 'Edit Hotel')
@section('heading', 'Edit Hotel')
@section('subheading', $hotel->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>{{ $hotel->name }}</h2>
            <p>Update the hotel's name, description, or image.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route('admin.hotels.show', $hotel) }}">View hotel</a>
            <a class="btn btn-white" href="{{ route('admin.hotels.index') }}">&larr; Back to hotels</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('admin.hotels.update', $hotel) }}" enctype="multipart/form-data" class="admin-form">
                @csrf
                @method('PUT')

                @include('admin.hotels.form', ['hotel' => $hotel])

                <div class="admin-form-actions">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                    <a class="btn btn-white" href="{{ route('admin.hotels.show', $hotel) }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection





