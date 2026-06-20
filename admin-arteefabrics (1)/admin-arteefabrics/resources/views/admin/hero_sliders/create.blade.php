@include('../header')

<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title">Add New Hero Slider</h3>
      <a href="{{ route('hero-sliders.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
    </div>

    <form action="{{ route('hero-sliders.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="card-body">
        {{-- Subheading --}}
        <div class="mb-3">
          <label for="subheading" class="form-label">Subheading</label>
          <input type="text" name="subheading" class="form-control" value="{{ old('subheading') }}" required>
          @error('subheading')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        {{-- Heading (supports multiple lines) --}}
        <div class="mb-3">
          <label for="heading" class="form-label">Heading</label>
          <textarea name="heading" class="form-control" rows="3" placeholder="Use line breaks to separate lines" required>{{ old('heading') }}</textarea>
          @error('heading')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        {{-- Button Text --}}
        <div class="mb-3">
          <label for="btn_text" class="form-label">Button Text</label>
          <input type="text" name="button_text" class="form-control" value="{{ old('button_text') }}" required>
          @error('btn_text')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        {{-- Image --}}
        <div class="mb-3">
          <label for="image" class="form-label">Slide Image</label>
          @include('components.category-image-upload', [
              'image' => old('image'),
              'inputName' => 'image',
              'mediaInputName' => 'image_media_id',
              'previewId' => 'hero-slider-create-image-preview',
              'fileInputId' => 'hero-slider-create-image-input',
              'hiddenInputId' => 'hero-slider-create-media-library-image',
              'altInputName' => 'image_alt',
              'altValue' => old('image_alt'),
              'label' => 'Hero Slider Image'
          ])
          @error('image')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save me-1"></i> Save Slider
        </button>
      </div>
    </form>
  </div>
</div>

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Media Library Event Handler Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle media library selection
    document.addEventListener('mediaSelected', function(event) {
        const detail = event.detail;
        const previewSelector = detail.previewSelector;
        const inputSelector = detail.inputSelector;

        // Update the preview image
        if (previewSelector) {
            const previewImg = document.querySelector(previewSelector);
            if (previewImg) {
                previewImg.src = detail.url;
                previewImg.alt = 'Selected Image';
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
        const fileInput = document.querySelector('#hero-slider-create-image-input');
        if (fileInput) {
            fileInput.value = '';
        }
    });

    // Handle file input change (clear media library selection when file is uploaded)
    const fileInput = document.querySelector('#hero-slider-create-image-input');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            // Clear media library selection when file is uploaded
            const hiddenInput = document.querySelector('#hero-slider-create-media-library-image');
            if (hiddenInput) {
                hiddenInput.value = '';
            }
        });
    }
});
</script>

@include('footer')