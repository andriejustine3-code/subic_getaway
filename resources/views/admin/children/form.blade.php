@php
    $item = $item ?? null;
    $nameField = $resource['nameField'];
@endphp

@include('admin.partials.errors')

<div class="admin-form">
    @if ($resource['hasPrice'])
        <div class="form-grid-2">
            <label class="field">
                <span>Room name</span>
                <input type="text" name="name" value="{{ old('name', $item?->name) }}" placeholder="e.g. Deluxe Room" required>
                @error('name') <small class="field-error">{{ $message }}</small> @enderror
            </label>

            <label class="field">
                <span>Price per night (â‚±)</span>
                <input type="number" name="price" value="{{ old('price', $item?->price) }}" min="0" step="0.01" placeholder="e.g. 3499.00" required>
                @error('price') <small class="field-error">{{ $message }}</small> @enderror
            </label>
        </div>
    @else
        <label class="field">
            <span>{{ ucfirst($resource['label']) }} title</span>
            <input type="text" name="{{ $nameField }}" value="{{ old($nameField, $item?->{$nameField}) }}" placeholder="Enter {{ $resource['label'] }} title" required>
            @error($nameField) <small class="field-error">{{ $message }}</small> @enderror
        </label>
    @endif

    <label class="field">
        <span>Description</span>
        <textarea name="description" rows="6" placeholder="Describe this {{ $resource['label'] }}..." required>{{ old('description', $item?->description) }}</textarea>
        @error('description') <small class="field-error">{{ $message }}</small> @enderror
    </label>

    <div class="field">
        <span>{{ ucfirst($resource['label']) }} image <em>(optional)</em></span>
        @include('admin.partials.image-field', [
            'current' => $item?->image,
            'previewId' => $resource['relation'].'ImagePreview',
        ])
        @error('image') <small class="field-error">{{ $message }}</small> @enderror
    </div>
</div>










