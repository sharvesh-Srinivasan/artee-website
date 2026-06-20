@include('../header')

<div class="container-fluid py-3">
    <div class="card card-primary card-outline shadow-sm">
        {{-- Card Header --}}
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Hero Slide
                </h3>
                <a href="{{ route('hero-sliders.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>
                    Back to List
                </a>
            </div>
        </div>

        {{-- Form Start --}}
        <form id="slider-form" action="{{ route('hero-sliders.update', $heroSlider->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row">
                    {{-- Column 1: Text Fields --}}
                    <div class="col-md-7">
                        <div class="form-group mb-3">
                            <label for="subheading">Subheading</label>
                            <input type="text" name="subheading" id="subheading" class="form-control @error('subheading') is-invalid @enderror" value="{{ old('subheading', $heroSlider->subheading) }}" required>
                            @error('subheading')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="heading">Heading</label>
                            <textarea name="heading" id="heading" class="form-control @error('heading') is-invalid @enderror" rows="3" required>{{ old('heading', $heroSlider->heading) }}</textarea>
                            <small class="form-text text-muted">Use the "Enter" key for line breaks.</small>
                            @error('heading')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="button_text">Button Text</label>
                            <input type="text" name="button_text" id="btn_text" class="form-control @error('button_text') is-invalid @enderror" value="{{ old('button_text', $heroSlider->button_text) }}" required>
                             @error('button_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Column 2: Image Uploader --}}
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="fw-semibold">Slide Image</label>
                            
                            {{-- Enhanced Image Upload Section --}}
                            <div class="image-upload-container">
                                {{-- Image Preview --}}
                                <div class="image-preview-wrapper mb-3">
                                    <div id="hero-slider-image-preview" class="image-preview border rounded d-flex align-items-center justify-content-center" style="min-height: 200px; background-color: #f8f9fa;">
                                        @php
                                            $imageData = json_decode(optional($heroSlider->image_media)->custom_properties, true);
                                            $imageUrl = $imageData['cdn_url'] ?? ($heroSlider->image ? asset($heroSlider->image) : null);
                                        @endphp
                                        @if($imageUrl)
                                            <img src="{{ $imageUrl }}" alt="Hero Slider Image" style="width: 100%; height: 200px; object-fit: cover;">
                                        @else
                                            <span class="text-muted">No image selected</span>
                                        @endif
                                    </div>
                                </div>
                                
                                {{-- Upload Options --}}
                                <div class="upload-options d-flex gap-2 mb-3">
                                    {{-- <input type="file" class="form-control" id="hero-slider-image-input" name="image" accept="image/*" style="display: none;">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('hero-slider-image-input').click();">
                                        <i class="fas fa-upload me-2"></i>Upload File
                                    </button> --}}
                                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
                                            data-preview-selector="#hero-slider-image-preview" data-input-selector="#hero-slider-media-library-image">
                                        <i class="fas fa-images me-2"></i>Media Library
                                    </button>
                                    {{-- <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearHeroImage()">
                                        <i class="fas fa-trash me-2"></i>Clear
                                    </button> --}}
                                </div>
                                
                                {{-- Alt Text --}}
                                <div class="mb-3">
                                    <label for="image_alt" class="form-label">Alt Text</label>
                                    <input type="text" class="form-control" id="image_alt" name="image_alt" 
                                           value="{{ old('image_alt', $heroSlider->image_alt ?? '') }}" placeholder="Describe the image for accessibility">
                                </div>
                                
                                {{-- Hidden input for media library selection --}}
                                <input type="hidden" id="hero-slider-media-library-image" name="image_media_id" 
                                       value="{{ old('image_media_id', $heroSlider->image_media_id ?? '') }}">
                            </div>
                            
                            <small class="form-text text-muted">Leave blank to keep the current image. Recommended size: 1920x800px.</small>
                            @error('image')
                                <div class="d-block invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Footer --}}
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-end">
                    <button type="submit" id="submit-button" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                        <i class="fas fa-save me-1"></i>
                        <span class="button-text">Update Slide</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@include('components.media-library-modal')

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
.image-preview {
    position: relative;
    overflow: hidden;
}

.image-preview img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.image-upload-container {
    border: 2px dashed #ddd;
    border-radius: 0.5rem;
    padding: 1rem;
    background-color: #fafafa;
}

.image-upload-container:hover {
    border-color: #007bff;
    background-color: #f8f9fa;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle media library selection
    document.addEventListener('mediaSelected', function(event) {
        const detail = event.detail;
        const previewSelector = detail.previewSelector;
        const inputSelector = detail.inputSelector;

        // Update the preview image
        if (previewSelector) {
            const previewDiv = document.querySelector(previewSelector);
            if (previewDiv) {
                previewDiv.innerHTML = `<img src="${detail.url}" alt="Selected Image" style="width: 100%; height: 200px; object-fit: cover;">`;
            }
        }

        // Update the hidden input with media ID
        if (inputSelector) {
            const hiddenInput = document.querySelector(inputSelector);
            if (hiddenInput) {
                hiddenInput.value = detail.id;
            }
        }

        // Clear file input if media is selected from library
        const fileInput = document.querySelector('#hero-slider-image-input');
        if (fileInput) {
            fileInput.value = '';
        }
    });

    // Handle file input change
    const fileInput = document.querySelector('#hero-slider-image-input');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            handleFilePreview(this, '#hero-slider-image-preview');
            
            // Clear media library selection when file is uploaded
            const hiddenInput = document.querySelector('#hero-slider-media-library-image');
            if (hiddenInput) {
                hiddenInput.value = '';
            }
        });
    }

    function handleFilePreview(input, previewSelector) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.querySelector(previewSelector);
                if (previewDiv) {
                    previewDiv.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 100%; height: 200px; object-fit: cover;">`;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Clear image function
    window.clearHeroImage = function() {
        const previewDiv = document.querySelector('#hero-slider-image-preview');
        const fileInput = document.querySelector('#hero-slider-image-input');
        const hiddenInput = document.querySelector('#hero-slider-media-library-image');
        const altInput = document.querySelector('#image_alt');

        if (previewDiv) {
            previewDiv.innerHTML = '<span class="text-muted">No image selected</span>';
        }
        if (fileInput) {
            fileInput.value = '';
        }
        if (hiddenInput) {
            hiddenInput.value = '';
        }
        if (altInput) {
            altInput.value = '';
        }
    };
});
</script>

@include('../footer')