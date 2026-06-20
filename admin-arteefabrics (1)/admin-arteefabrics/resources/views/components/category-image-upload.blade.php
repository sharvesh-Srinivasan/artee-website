
@php
    $image = $image ?? ($value ?? null);
    $mediaInputName = $mediaInputName ?? ($inputName ? $inputName . '_media' : 'media_library_image');
    $hiddenInputId = $hiddenInputId ?? ($fileInputId ? $fileInputId . '_media' : 'media-library-image');
    $altInputName = $altInputName ?? ($inputName ? $inputName . '_alt' : 'image_alt');
    $altValue = $altValue ?? old($altInputName);
@endphp
<div class="mb-4">
    <label class="form-label fw-semibold">{{$label ?? "Category Image"}}</label>
    <div class="image-upload-wrapper text-center @error($inputName) border-danger @enderror">
        <img 
            id="{{ $previewId }}"
            src="{{ $image ? asset($image) : 'https://placehold.co/300x300' }}"
            alt="Preview"
            class="img-thumbnail mb-2"
            style="max-width: 200px; max-height: 200px;"
        >
        {{-- <input 
            type="file" 
            name="{{ $inputName }}" 
            id="{{ $fileInputId }}" 
            class="form-control d-none"
            accept="image/png, image/jpeg, image/gif, image/webp"
            @if(!isset($image) || !$image) required @endif
        > --}}
        {{-- <label for="{{ $fileInputId }}" class="image-upload-label">
            <i class="fas fa-camera fa-lg"></i>
            <span class="ms-2">Choose Image</span>
        </label> --}}
    </div>
    
    <!-- Alt Tag Input Field -->
    <div class="mt-3">
        <label for="{{ $altInputName }}" class="form-label fw-semibold">Alt Text (Accessibility)</label>
        <input 
            type="text" 
            name="{{ $altInputName }}" 
            id="{{ $altInputName }}" 
            class="form-control @error($altInputName) is-invalid @enderror"
            value="{{ $altValue }}"
            placeholder="Describe the image for screen readers..."
            maxlength="255"
        >
        <small class="form-text text-muted">Provide a brief description of the image for accessibility and SEO purposes.</small>
        @error($altInputName)
            <div class="d-block invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="button" class="btn btn-outline-primary mt-2 fw-semibold shadow-sm px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
            data-preview-selector="#{{ $previewId }}" 
            data-input-selector="#{{ $hiddenInputId }}">
        <i class="fas fa-photo-film fa-lg"></i> <span>Select from Media Library</span>
    </button>
    <input type="hidden" name="{{ $mediaInputName }}" id="{{ $hiddenInputId }}">
    <small class="form-text text-muted">Click the image to upload a new one or select from media library. Recommended: 300x300px.</small>
    @error($inputName)
        <div class="d-block invalid-feedback">{{ $message }}</div>
    @enderror
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        var imageInput = document.getElementById(@json($fileInputId));
        var imagePreview = document.getElementById(@json($previewId));
        if (imageInput && imagePreview) {
            var imageWrapper = imageInput.closest('.image-upload-wrapper');
          
            imageInput.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    });
 
</script>
@endpush

@push('styles')

<style>
    .image-upload-wrapper {
        position: relative;
        border: 2px dashed #ddd;
        border-radius: .5rem;
        padding: 1.5rem;
        cursor: pointer;
        transition: border-color .15s ease-in-out, background-color .15s ease-in-out;
    }
    .image-upload-wrapper:hover {
        background-color: #f8f9fa;
        border-color: #0d6efd;
    }
    .image-upload-wrapper.border-danger {
        border-color: #dc3545 !important;
    }
  
    .image-upload-label {
        display: block;
        margin-top: 1rem;
        font-weight: 500;
        color: #495057;
        cursor: pointer;
    }
    .image-upload-label:hover {
        color: #0d6efd;
    }
    /* Scoped styles for the media modal */
    #mediaLibraryModal .modal-content {
        border-radius: 1.5rem;
        box-shadow: 0 1.5rem 2.5rem rgba(33,203,243,0.13)!important;
    }
    #mediaLibraryModal .modal-header {
        border-top-left-radius: 1.5rem;
        border-top-right-radius: 1.5rem;
        border-bottom: none;
    }
    #mediaLibraryModal .modal-title {
        font-size: 1.4rem;
        letter-spacing: -1px;
    }
    .media-modal-thumb-wrapper {
        transition: box-shadow .2s, transform .2s;
        border: 2px solid transparent;
    }
    .media-modal-thumb-wrapper:hover, .media-modal-thumb-wrapper.selected {
        box-shadow: 0 0.5rem 1.5rem rgba(25, 118, 210, 0.13)!important;
        border-color: #21cbf3;
        transform: translateY(-4px) scale(1.04);
    }
    .media-modal-thumb-wrapper.selected .media-thumb-overlay {
        display: block !important;
        background: rgba(33,203,243,0.22);
    }
    .media-modal-thumb-wrapper .media-thumb-overlay {
        pointer-events: none;
        z-index: 2;
    }
    #mediaLibraryModal .btn-close {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #1976d2;
    }
</style>
@endpush
@include('components.media-library-modal')
