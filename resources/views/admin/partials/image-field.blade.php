@php
    $previewId = $previewId ?? 'imagePreview';
    $fieldName = $fieldName ?? 'image';
    $value = current ?? null;
    $hasImage = filled($value) && file_exists(public_path($value));
@endphp

<div class="image-field">
    <div class="image-preview" id="{{ $previewId }}">
        @if ($hasImage)
            <img src="{{ asset($value) }}" alt="Current image">
        @else
            <span class="image-placeholder-text">No image<br>uploaded</span>
        @endif
    </div>

    <div class="image-field-controls">
        <input
            type="file"
            name="{{ $fieldName }}"
            accept="image/jpeg,image/png,image/webp,image/gif"
            data-image-input
            data-preview-target="#{{ $previewId }}">
        <small class="form-hint">JPG, PNG, WebP or GIF up to 4 MB. Leave blank to keep the current image. A placeholder is shown on the site when no image exists.</small>

        @if ($hasImage)
            <label class="check-row">
                <input type="checkbox" name="remove_image" value="1">
                <span>Remove the current image</span>
            </label>
        @endif
    </div>
</div>







