<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-12">
            <div class="card shadow-lg border-0 rounded-4">
                
                <div class="card-header bg-primary text-white rounded-top-4 p-4 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-folder-plus fa-2x me-3"></i>
                        <div>
                            <h3 class="mb-0 fw-bold"><?php echo e(isset($review) ? 'Edit Review' : 'Create Review'); ?></h3>
                            <small class="text-white-50">
                                <?php echo e(isset($review) ? 'Update the review details below' : 'Add a new review to your store'); ?>

                            </small>
                        </div>
                    </div>
                </div>

                
                <div class="card-body p-4 p-md-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($errors) && $errors->any()): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form action="<?php if(isset($review)): ?><?php echo e(route('admin.reviews.update', $review->id)); ?><?php else: ?><?php echo e(route('admin.reviews.store')); ?><?php endif; ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($review)): ?>
                            <?php echo method_field('PUT'); ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Customer Name</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?php echo e(old('customer_name', $review->customer_name ?? '')); ?>">
                        </div>

                        
                        <div class="mb-3">
                            <label class="form-label">Customer Image</label>
                            <div class="image-upload-container">
                                
                                <div class="image-preview-wrapper mb-3">
                                    <div id="customerImagePreview" class="image-preview border rounded d-flex align-items-center justify-content-center" style="min-height: 200px; background-color: #f8f9fa;">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($review)): ?>
                                            <?php
                                                $imageData = json_decode(optional($review->customerImageMedia)->custom_properties, true);
                                                $imageUrl = $imageData['cdn_url'] ?? ($review->customer_image ? asset($review->customer_image) : null);
                                            ?>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($imageUrl): ?>
                                                <img src="<?php echo e($imageUrl); ?>" alt="Customer Image" style="width: 100%; height: 200px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="text-muted">No image selected</span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No image selected</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                                
                                
                                <div class="upload-options d-flex gap-2 mb-3">
                                    
                                    <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
                                            data-preview-selector="#customerImagePreview" data-input-selector="#customer_image_media_id">
                                        <i class="fas fa-images me-2"></i>Media Library
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearCustomerImage()">
                                        <i class="fas fa-trash me-2"></i>Clear
                                    </button>
                                </div>
                                
                                
                                <div class="mb-3">
                                    <label for="customer_image_alt" class="form-label">Alt Text</label>
                                    <input type="text" class="form-control" id="customer_image_alt" name="customer_image_alt" 
                                           value="<?php echo e(old('customer_image_alt', $review->customer_image_alt ?? '')); ?>" placeholder="Describe the customer image">
                                </div>
                                
                                
                                <input type="hidden" id="customer_image_media_id" name="customer_image_media_id" 
                                       value="<?php echo e(old('customer_image_media_id', $review->customer_image_media_id ?? '')); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="product_id" class="form-label">Select Product</label>
                            <select class="form-select" id="product_id" name="product_id">
                                <option value="">Select Product</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($product->id); ?>" <?php echo e((old('product_id', $review->product_id ?? '') == $product->id) ? 'selected' : ''); ?>><?php echo e($product->title); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating</label>
                            <select class="form-select" id="rating" name="rating">
                                <option value="">Select Rating</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?php echo e($i); ?>" <?php echo e((old('rating', $review->rating ?? '') == $i) ? 'selected' : ''); ?>><?php echo e($i); ?> Star<?php echo e($i > 1 ? 's' : ''); ?></option>
                                <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="review_date" class="form-label">Review Date</label>
                            <input type="date" class="form-control" id="review_date" name="review_date" value="<?php echo e(old('review_date', $review->review_date ?? '')); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="review" class="form-label">Review</label>
                            <textarea class="form-control" id="review" name="review" rows="4"><?php echo e(old('review', $review->review ?? '')); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="1" <?php echo e((old('status', $review->status ?? '') == 1) ? 'selected' : ''); ?>>Approved</option>
                                <option value="0" <?php echo e((old('status', $review->status ?? '') == 0) ? 'selected' : ''); ?>>Pending</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary"><?php echo e(isset($review) ? 'Update Review' : 'Create Review'); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include Media Library Modal -->
<?php echo $__env->make('components.media-library-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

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
        const fileInput = document.querySelector('#customer_image');
        if (fileInput) {
            fileInput.value = '';
        }
    });

    // Handle file input change
    const fileInput = document.querySelector('#customer_image');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            handleFilePreview(this, '#customerImagePreview');
            
            // Clear media library selection when file is uploaded
            const hiddenInput = document.querySelector('#customer_image_media_id');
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

    // Clear customer image function
    window.clearCustomerImage = function() {
        const previewDiv = document.querySelector('#customerImagePreview');
        const fileInput = document.querySelector('#customer_image');
        const hiddenInput = document.querySelector('#customer_image_media_id');
        const altInput = document.querySelector('#customer_image_alt');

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

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/reviews/create.blade.php ENDPATH**/ ?>