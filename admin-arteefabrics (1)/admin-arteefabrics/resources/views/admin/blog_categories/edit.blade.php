@include('../header')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="card shadow-lg border-0 rounded-4">
                {{-- Card Header --}}
                <div
                    class="card-header bg-primary text-white rounded-top-4 p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-edit fa-2x me-3"></i>
                        <div>
                            <h3 class="mb-0 fw-bold">Edit Blog Category</h3>
                            <small class="text-white-50">Update category information</small>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="card-body p-4 p-md-5">
                    <form id="category-form" action="{{ route('admin.blog-categories.update', $blogCategory->id) }}" method="POST" autocomplete="off">
                        @csrf
                        @method('PUT')

                        {{-- Category Name --}}
                        <div class="form-floating mb-4">
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror" 
                                value="{{ old('name', $blogCategory->name) }}"
                                required placeholder="Category Name">
                            <label for="name">Category Name</label>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category Slug --}}
                        <div class="form-floating mb-4">
                            <input type="text" name="slug" id="slug"
                                class="form-control @error('slug') is-invalid @enderror" 
                                value="{{ old('slug', $blogCategory->slug) }}"
                                placeholder="Category Slug">
                            <label for="slug">Slug</label>
                            <div class="form-text">The slug will be automatically generated from the name.</div>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- {{-- Category Description --}}
                        <div class="form-floating mb-4">
                            <textarea name="description" id="description"
                                class="form-control @error('description') is-invalid @enderror" style="height: 100px;"
                                placeholder="Category Description">{{ old('description', $blogCategory->description) }}</textarea>
                            <label for="description">Description (Optional)</label>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> -->

                        {{-- Parent Category --}}
                        <div class="form-floating mb-4">
                            <select name="parent_id" id="parent_id"
                                class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">Select Parent Category (Optional)</option>
                                @foreach(\App\Models\BlogCategory::active()->whereNull('parent_id')->where('id', '!=', $blogCategory->id)->get() as $parentCategory)
                                    <option value="{{ $parentCategory->id }}" 
                                        {{ old('parent_id', $blogCategory->parent_id) == $parentCategory->id ? 'selected' : '' }}>
                                        {{ $parentCategory->name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="parent_id">Parent Category</label>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Sort Order --}}
                        <div class="form-floating mb-4">
                            <input type="number" name="sort_order" id="sort_order"
                                class="form-control @error('sort_order') is-invalid @enderror"
                                value="{{ old('sort_order', $blogCategory->sort_order) }}" min="0" placeholder="Sort Order">
                            <label for="sort_order">Sort Order</label>
                            <div class="form-text">Lower numbers appear first.</div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- {{-- Color Code --}}
                        <div class="mb-4">
                            <label class="form-label fw-medium">Category Color</label>
                            <div class="input-group">
                                <input type="color" name="color_code" id="color_code"
                                    class="form-control form-control-color @error('color_code') is-invalid @enderror"
                                    value="{{ old('color_code', $blogCategory->color_code) }}" title="Choose category color">
                                <input type="text" class="form-control" 
                                    value="{{ old('color_code', $blogCategory->color_code) }}"
                                    readonly id="color_display">
                            </div>
                            <div class="form-text">This color can be used for category badges and styling.</div>
                            @error('color_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> -->

                        {{-- SEO Meta Title --}}
                        <div class="form-floating mb-4">
                            <input type="text" name="meta_title" id="meta_title"
                                class="form-control @error('meta_title') is-invalid @enderror"
                                value="{{ old('meta_title', $blogCategory->meta_title) }}" maxlength="60" placeholder="SEO Meta Title">
                            <label for="meta_title">SEO Meta Title (Optional)</label>
                            <div class="form-text">Recommended: 50-60 characters. Leave empty to use category name.</div>
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> 

                        {{-- SEO Meta Description --}}
                        <div class="form-floating mb-4">
                            <textarea name="meta_description" id="meta_description"
                                class="form-control @error('meta_description') is-invalid @enderror"
                                style="height: 80px;" maxlength="160"
                                placeholder="SEO Meta Description">{{ old('meta_description', $blogCategory->meta_description) }}</textarea>
                            <label for="meta_description">SEO Meta Description (Optional)</label>
                            <div class="form-text">Recommended: 150-160 characters.</div>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- {{-- Status - Use 1/0 instead of true/false strings --}}
                        <div class="form-floating mb-4">
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="1" {{ old('status', $blogCategory->status ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $blogCategory->status ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <label for="status">Status</label>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> -->

                        <!-- {{-- Featured Status --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured"
                                value="1" {{ old('is_featured', $blogCategory->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured Category</label>
                            <div class="form-text">Featured categories may be highlighted on the website.</div>
                        </div> -->

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-end gap-2 mt-5">
                            <a href="{{ route('admin.blog-categories.index') }}"
                                class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="fas fa-save me-1"></i> Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Automatic slug generation
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');

            function generateSlug(text) {
                return text.toLowerCase()
                    .replace(/[^a-z0-9-]/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
            }

            nameInput.addEventListener('input', function () {
                slugInput.value = generateSlug(this.value);
            });

            // Color picker synchronization
            const colorInput = document.getElementById('color_code');
            const colorDisplay = document.getElementById('color_display');

            if (colorInput && colorDisplay) {
                colorInput.addEventListener('input', function () {
                    colorDisplay.value = this.value;
                });

                colorDisplay.addEventListener('input', function () {
                    if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                        colorInput.value = this.value;
                    }
                });
            }

            // Character count for meta fields
            const metaTitle = document.getElementById('meta_title');
            const metaDescription = document.getElementById('meta_description');

            function updateCharCount(input, max) {
                const current = input.value.length;
                const remaining = max - current;
                let helpText = input.parentElement.querySelector('.form-text');

                if (!helpText) return;

                const originalText = helpText.textContent.split('(')[0];
                helpText.textContent = `${originalText}(${current}/${max} characters)`;

                if (remaining < 10) {
                    helpText.classList.add('text-warning');
                } else {
                    helpText.classList.remove('text-warning');
                }
            }

            if (metaTitle) {
                metaTitle.addEventListener('input', () => updateCharCount(metaTitle, 60));
                updateCharCount(metaTitle, 60); // Initial count
            }

            if (metaDescription) {
                metaDescription.addEventListener('input', () => updateCharCount(metaDescription, 160));
                updateCharCount(metaDescription, 160); // Initial count
            }

            // Form submission handling
            const form = document.getElementById('category-form');
            const submitButton = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function () {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
            });
        });
    </script>
@endpush

@include('../footer')