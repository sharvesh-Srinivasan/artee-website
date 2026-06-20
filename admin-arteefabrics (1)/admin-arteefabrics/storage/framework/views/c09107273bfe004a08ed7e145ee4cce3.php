<?php echo $__env->make('../header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-12">
            <div class="card shadow-lg border-0 rounded-4">
                
                <div
                    class="card-header bg-primary text-white rounded-top-4 p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-folder-plus fa-2x me-3"></i>
                        <div>
                            <h3 class="mb-0 fw-bold"><?php echo e(isset($category) ? 'Edit Category' : 'Create New Category'); ?>

                            </h3>
                            <small class="text-white-50">
                                <?php echo e(isset($category) ? 'Update the category details below' : 'Add a new category to your store'); ?>

                            </small>
                        </div>
                    </div>
                </div>

                
                <div class="card-body p-4 p-md-5">
                    <form id="category-form"
                        action="<?php echo e(isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store')); ?>"
                        method="POST" enctype="multipart/form-data" autocomplete="">
                        <?php echo csrf_field(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($category)): ?>
                            <?php echo method_field('PUT'); ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i>Basic Information
                                </h5>
                            </div>
                        </div>

                        
                        <div class="form-floating mb-4">
                            <select name="parent_id" id="parent_id" class="form-control <?php $__errorArgs = ['parent_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <option value="0" <?php echo e(old('parent_id', $category->parent_id ?? '') == 0 ? 'selected' : ''); ?>>No Parent (Top Level)</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($cat->id); ?>" <?php echo e(old('parent_id', $category->parent_id ?? '') == $cat->id ? 'selected' : ''); ?>>
                                        <?php echo e($cat->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                            <label for="parent_id">Parent Category</label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['parent_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="form-floating mb-4">
                            <input type="text" name="name" id="name"
                                class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e(old('name', $category->name ?? '')); ?>" required placeholder="Category Name">
                            <label for="name">Category Name</label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="mb-4">
                            <label class="form-label fw-medium">Category Image</label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($category) && $category->media_id && $category->category_media): ?>
                                <?php
                                    $customProperties = json_decode($category->category_media->custom_properties, true);
                                    $imageUrl = $customProperties['cdn_url'] ?? null;
                                ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="position-relative" style="max-width: 200px;">
                                <img id="category-image-preview"
                                    src="<?php echo e(old('image', $imageUrl ?? 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2VlZSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiNhYWEiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=')); ?>"
                                    alt="Category Image Preview" class="img-thumbnail w-100 cursor-pointer mb-2"
                                    style="cursor: pointer; height: 150px; object-fit: cover;" data-bs-toggle="modal"
                                    data-bs-target="#mediaLibraryModal" data-preview-selector="#category-image-preview"
                                    data-input-selector="#category-image-input">
                                <button type="button"
                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle <?php echo e(old('media_id', $category->media_id ?? '') ? '' : 'd-none'); ?>"
                                    id="remove-image-btn"
                                    style="width: 24px; height: 24px; padding: 0; line-height: 24px;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="mt-2 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#mediaLibraryModal" data-preview-selector="#category-image-preview"
                                    data-input-selector="#category-image-input">
                                    <i class="fas fa-photo-film me-1"></i> Choose from Media Library
                                </button>
                            </div>
                            <input type="hidden" name="media_id" id="category-image-input"
                                value="<?php echo e(old('media_id', $category->media_id ?? '')); ?>">
                            <div class="form-text">Recommended size: 800x600px. Max file size: 2MB.</div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['media_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback d-block"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="row mb-4 mt-5">
                            <div class="col-12">
                                <h5 class="text-success mb-3">
                                    <i class="fas fa-search me-2"></i>SEO Settings
                                </h5>
                                <p class="text-muted small mb-3">
                                    Optimize your category for search engines. If left empty, default values will be
                                    generated automatically.
                                </p>
                            </div>
                        </div>

                        
                        <div class="form-floating mb-4">
                            <input type="text" name="meta_title" id="meta_title"
                                class="form-control <?php $__errorArgs = ['meta_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e(old('meta_title', $category->meta_title ?? '')); ?>" placeholder="Meta Title"
                                maxlength="60">
                            <label for="meta_title">Meta Title</label>
                            <div class="form-text">
                                <small class="text-muted">
                                    Recommended: 50-60 characters.
                                    <span
                                        id="meta-title-count"><?php echo e(strlen(old('meta_title', $category->meta_title ?? ''))); ?></span>/60
                                    characters
                                </small>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="form-floating mb-4">
                            <textarea name="meta_description" id="meta_description"
                                class="form-control <?php $__errorArgs = ['meta_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Meta Description" style="height: 100px"
                                maxlength="160"><?php echo e(old('meta_description', $category->meta_description ?? '')); ?></textarea>
                            <label for="meta_description">Meta Description</label>
                            <div class="form-text">
                                <small class="text-muted">
                                    Recommended: 120-160 characters.
                                    <span
                                        id="meta-description-count"><?php echo e(strlen(old('meta_description', $category->meta_description ?? ''))); ?></span>/160
                                    characters
                                </small>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['meta_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <label for="description">Description</label>
                        <div class="form-floating mb-4">
                            <textarea name="description" id="summernote"
                                class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Meta Description" style="height: 100px"
                                maxlength="160"><?php echo e(old('description', $category->description ?? '')); ?></textarea>
                            <div class="form-text">
                                <small class="text-muted">
                                    Recommended: 120-160 characters.
                                    <span
                                        id="meta-description-count"><?php echo e(strlen(old('description', $category->description ?? ''))); ?></span>/160
                                    characters
                                </small>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <label for="description_2">Description 2</label>
                        <div class="form-floating mb-4">
                            <textarea name="description_2" id="summernote2"
                                class="form-control <?php $__errorArgs = ['description_2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="Meta Description" style="height: 100px"
                                maxlength="160"><?php echo e(old('description_2', $category->description_2 ?? '')); ?></textarea>
                            <div class="form-text">
                                <small class="text-muted">
                                    Recommended: 120-160 characters.
                                    <span
                                        id="meta-description_2-count"><?php echo e(strlen(old('description_2', $category->description_2 ?? ''))); ?></span>/160
                                    characters
                                </small>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description_2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <!-- <div class="card bg-light mb-4">
                            <div class="card-header bg-transparent">
                                <small class="text-muted fw-bold">
                                    <i class="fas fa-eye me-1"></i>Search Engine Preview (Frontend Website)
                                </small>
                            </div>
                            <div class="card-body">
                                <div class="seo-preview">
                                    <div class="preview-title text-primary text-decoration-underline fw-bold"
                                        style="font-size: 18px;">
                                        <?php echo e(old('meta_title', $category->meta_title ?? (old('name', $category->name ?? 'Category Name')))); ?>

                                    </div>
                                    <div class="preview-url text-success small">
                                        <?php echo e(config('app.frontend_url')); ?>/<?php echo e(Str::slug(old('name', $category->name ?? 'category-name'))); ?>

                                    </div>
                                    <div class="preview-description text-muted small mt-1">
                                        <?php echo e(old('meta_description', $category->meta_description ?? 'Browse our ' . (old('name', $category->name ?? 'category')) . ' collection and discover amazing products.')); ?>

                                    </div>
                                </div>
                            </div>
                        </div> -->

                        
                        <div class="d-flex justify-content-end gap-2 mt-5">
                            <a href="<?php echo e(route('admin.categories.index')); ?>"
                                class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                            <button type="submit" id="submit-button"
                                class="btn btn-success rounded-pill px-4 shadow-sm">
                                <span class="spinner-border spinner-border-sm d-none me-2" role="status"
                                    aria-hidden="true"></span>
                                <i class="fas fa-check me-1"></i>
                                <span
                                    class="button-text"><?php echo e(isset($category) ? 'Update Category' : 'Create Category'); ?></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<?php echo $__env->make('components.media-library-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>



<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Character counters
            const metaTitleInput = document.getElementById('meta_title');
            const metaDescriptionInput = document.getElementById('meta_description');
            const nameInput = document.getElementById('name');

            const metaTitleCount = document.getElementById('meta-title-count');
            const metaDescriptionCount = document.getElementById('meta-description-count');

            const previewTitle = document.querySelector('.preview-title');
            const previewDescription = document.querySelector('.preview-description');
            const previewUrl = document.querySelector('.preview-url');

            // Update character counts
            function updateCharCount(input, counter) {
                if (!counter) return;
                counter.textContent = input.value.length;

                // Color coding for character limits
                const maxLength = input.getAttribute('maxlength');
                if (input.value.length > maxLength * 0.9) {
                    counter.classList.add('text-warning');
                    counter.classList.remove('text-success');
                } else if (input.value.length > maxLength * 0.7) {
                    counter.classList.add('text-success');
                    counter.classList.remove('text-warning');
                } else {
                    counter.classList.remove('text-warning', 'text-success');
                }
            }

            // Update SEO preview
            function updateSeoPreview() {
                const nameValue = nameInput.value || 'Category Name';
                const titleValue = metaTitleInput.value || nameValue;
                const descValue = metaDescriptionInput.value || `Browse our ${nameValue} collection and discover amazing products.`;
                const urlSlug = nameValue.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');

                if (previewTitle) previewTitle.textContent = titleValue;
                if (previewDescription) previewDescription.textContent = descValue;
                if (previewUrl) previewUrl.textContent = `<?php echo e(config('app.frontend_url')); ?>/categories/${urlSlug}`;
            }

            // Event listeners
            if (metaTitleInput) {
                metaTitleInput.addEventListener('input', function () {
                    updateCharCount(this, metaTitleCount);
                    updateSeoPreview();
                });
            }

            if (metaDescriptionInput) {
                metaDescriptionInput.addEventListener('input', function () {
                    updateCharCount(this, metaDescriptionCount);
                    updateSeoPreview();
                });
            }

            if (nameInput) {
                nameInput.addEventListener('input', function () {
                    updateSeoPreview();
                });
            }

            // Initial updates
            if (metaTitleInput && metaTitleCount) updateCharCount(metaTitleInput, metaTitleCount);
            if (metaDescriptionInput && metaDescriptionCount) updateCharCount(metaDescriptionInput, metaDescriptionCount);
            updateSeoPreview();

            // Handle media selection
            document.addEventListener('mediaSelected', function (e) {
                const preview = document.querySelector(e.detail.previewSelector);
                const input = document.querySelector(e.detail.inputSelector);
                const removeBtn = document.getElementById('remove-image-btn');

                if (preview && input) {
                    preview.src = e.detail.url;
                    input.value = e.detail.id;
                    if (removeBtn) removeBtn.classList.remove('d-none');
                }
            });

            // Handle image removal
            const removeBtn = document.getElementById('remove-image-btn');
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    const preview = document.getElementById('category-image-preview');
                    const input = document.getElementById('category-image-input');

                    if (preview) preview.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1zbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2VlZSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMjAiIGZpbGw9IiNhYWEiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';
                    if (input) input.value = '';
                    this.classList.add('d-none');
                });
            }
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('../footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/categories/create.blade.php ENDPATH**/ ?>