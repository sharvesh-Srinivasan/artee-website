@extends('layouts.app')
@section('title', 'Create Blog Post')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor {
            margin-bottom: 0;
        }

        .note-editor.note-frame {
            border: 1px solid #dee2e6;
        }

        .note-editor .note-toolbar {
            background-color: #f8f9fa;
        }

        .featured-image-preview {
            max-width: 150px;
            height: auto;
        }

        .shortcode-btn {
            margin: 5px;
            padding: 5px 10px;
            font-size: 12px;
        }

        #shortcode-helper {
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-4">
        <div class="row mb-3">
            <div class="col">
                <h1 class="h3">Create Blog Post</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog Posts</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </nav>
            </div>
        </div>
        <form action="{{ route('admin.blog-posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                    name="title" value="{{ old('title') }}" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <div class="input-group">
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" id="slug"
                                        name="slug" value="{{ old('slug') }}" readonly>
                                    <!-- <button class="btn btn-outline-secondary" type="button" id="edit-slug-btn">
                                            <i class="bi bi-pencil"></i>
                                        </button> -->
                                </div>
                                <small class="form-text text-muted">The slug will be automatically generated from the title.
                                    Click the edit button to customize it.</small>
                                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>


                            <div class="mb-3">
                                <label for="categories" class="form-label">Categories</label>
                                <select name="categories[]" id="categories"
                                    class="form-select @error('categories') is-invalid @enderror" multiple>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'selected' : '' }}>
                                            {{ $category->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categories')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="excerpt" class="form-label">Excerpt</label>
                                <textarea class="form-control @error('excerpt') is-invalid @enderror" id="excerpt"
                                    name="excerpt" rows="2">{{ old('excerpt') }}</textarea>
                                <small class="form-text text-muted">A brief summary of the post. If left empty, it will be
                                    automatically generated from the content.</small>
                                @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="content" class="form-label">Content <span class="text-danger">*</span></label>
                                <div class="mb-2">

                                </div>
                                <textarea class="form-control @error('content') is-invalid @enderror" id="content"
                                    name="content" rows="10">{{ old('content') }}</textarea>
                                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Featured Image</label>
                                <div class="position-relative" style="max-width: 150px;">
                                    <img id="featured-image-preview"
                                        src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2VlZSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiNhYWEiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4="
                                        alt="Featured Image Preview" class="img-thumbnail w-100 cursor-pointer"
                                        style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal"
                                        data-preview-selector="#featured-image-preview"
                                        data-input-selector="#featured-image-input">
                                    <button type="button"
                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle d-none"
                                        id="remove-image-btn"
                                        style="width: 24px; height: 24px; padding: 0; line-height: 24px;">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="media_id" id="featured-image-input"
                                    value="{{ old('media_id') }}">
                                @error('media_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published
                                    </option>
                                    <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived
                                    </option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="published_at" class="form-label">Publish Date</label>
                                <input type="datetime-local"
                                    class="form-control @error('published_at') is-invalid @enderror" id="published_at"
                                    name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                                @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">Create Blog Post</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Include Media Library Modal Component --}}
    <x-media-library-modal />

@endsection

@push('scripts')
    <!-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize Summernote
            $('#content').summernote({
                placeholder: 'Write your content here...',
                tabsize: 2,
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'italic', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onImageUpload: function (files) {
                        // When image is uploaded via Summernote, open media library
                        const modal = new bootstrap.Modal(document.getElementById('mediaLibraryModal'));
                        modal.show();
                    }
                }
            });

            // Handle shortcode buttons
            $('.shortcode-btn').on('click', function () {
                const shortcode = $(this).data('shortcode');
                $('#content').summernote('pasteHTML', shortcode);
                $('#shortcodeHelperModal').modal('hide');
            });

            // Handle media library selection for editor
            document.addEventListener('mediaSelected', function (e) {
                if (e.detail.forEditor) {
                    $('#content').summernote('insertImage', e.detail.url);
                } else {
                    const preview = document.querySelector('#featured-image-preview');
                    const input = document.querySelector('#featured-image-input');
                    const removeBtn = document.querySelector('#remove-image-btn');

                    if (preview && input && e.detail.mimeType?.startsWith('image/')) {
                        preview.src = e.detail.url;
                        input.value = e.detail.id;
                        removeBtn.classList.remove('d-none');
                    } else if (!e.detail.mimeType?.startsWith('image/')) {
                        alert('Please select an image file.');
                    }
                }
            });

            // Handle featured image removal
            document.querySelector('#remove-image-btn')?.addEventListener('click', function (e) {
                e.preventDefault();
                const preview = document.querySelector('#featured-image-preview');
                const input = document.querySelector('#featured-image-input');
                const removeBtn = document.querySelector('#remove-image-btn');

                if (preview && input) {
                    preview.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1zbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2VlZSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiNhYWEiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';
                    input.value = '';
                    removeBtn.classList.add('d-none');
                }
            });

            // Automatic slug generation from title
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');
            const editSlugBtn = document.getElementById('edit-slug-btn');
            let slugEditable = false;

            // Function to update slug
            async function updateSlug(title) {
                try {
                    const response = await fetch('{{ route('admin.blog-posts.check-slug') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ title: title })
                    });

                    if (!response.ok) throw new Error('Network response was not ok');

                    const data = await response.json();
                    slugInput.value = data.slug;
                } catch (error) {
                    console.error('Error:', error);
                    // Fallback slug generation if API fails
                    slugInput.value = title.toLowerCase()
                        .replace(/[^a-z0-9-]/g, '-')
                        .replace(/-+/g, '-')
                        .replace(/^-|-$/g, '');
                }
            }

            // Update slug when title changes
            titleInput.addEventListener('input', function () {
                if (!slugEditable) {
                    updateSlug(this.value);
                }
            });

            // Toggle slug input editability
            editSlugBtn.addEventListener('click', function () {
                slugEditable = !slugEditable;
                slugInput.readOnly = !slugEditable;

                if (slugEditable) {
                    editSlugBtn.classList.add('btn-primary');
                    editSlugBtn.classList.remove('btn-outline-secondary');
                    slugInput.focus();
                } else {
                    editSlugBtn.classList.remove('btn-primary');
                    editSlugBtn.classList.add('btn-outline-secondary');
                    // Update slug when finishing edit
                    updateSlug(titleInput.value);
                }
            });

            // Format slug input while typing
            slugInput.addEventListener('input', function () {
                this.value = this.value.toLowerCase()
                    .replace(/[^a-z0-9-]/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
            });
        });


        // Add this to your scripts section
        $(document).ready(function () {
            $('#categories').select2({
                placeholder: 'Select categories',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush