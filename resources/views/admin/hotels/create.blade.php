@extends('layouts.admin')

@section('title', 'Add Hotel')
@section('heading', 'Add Hotel')
@section('subheading', 'Create a new property listing')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>New hotel</h2>
            <p>You can add features, amenities, and rooms after saving.</p>
        </div>
        <div class="admin-actions">
            <a class="btn btn-white" href="{{ route('admin.hotels.index') }}">&larr; Back to hotels</a>
        </div>
    </div>

    <section class="panel">
        <div class="panel-body">
            <form method="POST" action="{{ route('admin.hotels.store') }}" enctype="multipart/form-data" class="admin-form">
                @csrf

                @include('admin.hotels.form')

                <div class="admin-form-actions">
                    <button class="btn btn-primary" type="submit">Save hotel</button>
                    <a class="btn btn-white" href="{{ route('admin.hotels.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection





