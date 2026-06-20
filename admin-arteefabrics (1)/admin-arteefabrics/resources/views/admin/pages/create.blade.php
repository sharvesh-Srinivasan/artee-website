@extends('layouts.app')

@section('title', 'Create New Page')

@section('content')
    <div class="container-fluid">
        <!-- Display success/error messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create New Page</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Pages
                            </a>
                        </div>
                    </div>
                    <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Basic Information -->
                                    <div class="form-group mb-3">
                                        <label for="title">Page Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                                            id="title" name="title" value="{{ old('title') }}" required>
                                        @error('title')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="slug">URL Slug</label>
                                        <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                            id="slug" name="slug" value="{{ old('slug') }}"
                                            placeholder="Leave empty to auto-generate from title">
                                        @error('slug')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="category_id" class="form-label">Category</label>
                                        <div class="input-group">
                                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                                <option value="">-- None --</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal" title="Add Category">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                            @error('category_id')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="content">Page Content <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content"
                                            required>{{ old('content') }}</textarea>
                                        @error('content')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-4">
                                    <!-- Page Settings -->
                                    <div class="card mb-3">
                                        <div class="card-header">
                                            <h5 class="card-title">Page Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group mb-3">
                                                <label for="status">Status <span class="text-danger">*</span></label>
                                                <select class="form-control @error('status') is-invalid @enderror"
                                                    id="status" name="status" required>
                                                    <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                                                        Draft</option>
                                                    <option value="published"
                                                        {{ old('status') == 'published' ? 'selected' : '' }}>Published
                                                    </option>
                                                    <option value="archived"
                                                        {{ old('status') == 'archived' ? 'selected' : '' }}>Archived
                                                    </option>
                                                </select>
                                                @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="sort_order">Sort Order</label>
                                                <input type="number"
                                                    class="form-control @error('sort_order') is-invalid @enderror"
                                                    id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                                                    min="0">
                                                @error('sort_order')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SEO Settings -->
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">SEO Settings</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group mb-3">
                                                <label for="meta_title">Meta Title</label>
                                                <input type="text"
                                                    class="form-control @error('meta_title') is-invalid @enderror"
                                                    id="meta_title" name="meta_title" value="{{ old('meta_title') }}"
                                                    maxlength="60">
                                                @error('meta_title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <small class="form-text text-muted">
                                                    Recommended: 50-60 characters
                                                </small>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="meta_description">Meta Description</label>
                                                <textarea class="form-control @error('meta_description') is-invalid @enderror" id="meta_description"
                                                    name="meta_description" rows="3" maxlength="160">{{ old('meta_description') }}</textarea>
                                                @error('meta_description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <small class="form-text text-muted">
                                                    Recommended: 150-160 characters
                                                </small>
                                            </div>

                                            <div class="form-group mb-3">
                                                <label for="meta_keywords">Meta Keywords</label>
                                                <input type="text"
                                                    class="form-control @error('meta_keywords') is-invalid @enderror"
                                                    id="meta_keywords" name="meta_keywords"
                                                    value="{{ old('meta_keywords') }}"
                                                    placeholder="keyword1, keyword2, keyword3">
                                                @error('meta_keywords')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Create Page
                            </button>
                            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addCategoryForm">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="new_category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="new_category_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_category_slug" class="form-label">Slug</label>
                            <input type="text" class="form-control" id="new_category_slug" name="slug" placeholder="Leave empty to auto-generate">
                        </div>
                        <div class="mb-3">
                            <label for="new_category_description" class="form-label">Description</label>
                            <textarea class="form-control" id="new_category_description" name="description" rows="2"></textarea>
                        </div>
                        <div id="addCategoryError" class="text-danger small"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <!-- Add Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <!-- Replace CKEditor with Summernote -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('#content').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'italic', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onChange: function(contents) {
                        $('#content').val(contents);
                    }
                }
            });

            // Auto-generate slug from title
            let slugManuallyEdited = false;
            
            $('#title').on('input', function() {
                if (!slugManuallyEdited) {
                    generateSlug(this.value);
                }
            });

            $('#slug').on('input', function() {
                slugManuallyEdited = true;
            });

            function generateSlug(title) {
                const slug = title.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-+|-+$/g, '');
                $('#slug').val(slug);
            }

            // Auto-generate slug for new category
            $('#new_category_name').on('input', function() {
                let name = $(this).val();
                let slug = name.toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-+|-+$/g, '');
                $('#new_category_slug').val(slug);
            });

            // Handle add category form submit
            $('#addCategoryForm').on('submit', function(e) {
                e.preventDefault();
                $('#addCategoryError').text('');
                
                let formData = {
                    name: $('#new_category_name').val(),
                    slug: $('#new_category_slug').val(),
                    description: $('#new_category_description').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                };

                $.ajax({
                    url: '{{ route("admin.page-categories.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            // Add new category to dropdown and select it
                            let option = $('<option></option>')
                                .val(response.category.id)
                                .text(response.category.name)
                                .prop('selected', true);
                            $('#category_id').append(option);
                            
                            // Hide modal and reset form
                            $('#addCategoryModal').modal('hide');
                            $('#addCategoryForm')[0].reset();
                        } else {
                            $('#addCategoryError').text(response.message || 'Failed to add category.');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Failed to add category.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors)[0][0];
                        }
                        $('#addCategoryError').text(msg);
                    }
                });
            });

            // Ensure Summernote data is synced to textarea before form submit
            $('form[action="{{ route("admin.pages.store") }}"]').on('submit', function(e) {
                if ($('#content').summernote) {
                    $('#content').val($('#content').summernote('code'));
                }
            });
        });
    </script>
@endpush
