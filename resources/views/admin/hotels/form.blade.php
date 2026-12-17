@php
    $hotel = hotel ?? null;
@endphp

@include('admin.partials.errors')

<div class="admin-form">
    <label class="field">
        <span>Hotel name</span>
        <input type="text" name="name" value="{{ old('name', $hotel?->name) }}" placeholder="e.g. Seorabeol Grand Leisure Hotel" required>
        @error('name') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <label class="field">
        <span>Description</span>
        <textarea name="description" rows="7" placeholder="Describe the hotel, its location, and what makes it a good place to stay..." required>{{ old('description', $hotel?->description) }}</textarea>
        @error('description') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <div class="field">
        <span>Hotel image <em>(optional)</em></span>
        @include('admin.partials.image-field', [
            'current' => $hotel?->image,
            'previewId' => 'hotelImagePreview',
        ])
        @error('image') <small class="field-error">{{ $message }}</small> @enderror
    </div>
</div>






