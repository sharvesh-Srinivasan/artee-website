<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="mb-3">
    <a href="<?php echo e(route('admin.old-redirects.create')); ?>" class="btn flex float-end mt-4 btn-outline-primary btn-sm">
        <i class="bi bi-plus me-1"></i> Create old Routes
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Old Redirects</h5>
        <p class="text-muted small mb-0">
            Manage old URL redirects for your site.
        </p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Old URL</th>
                        <th>New URL</th>
                        <th>Status Code</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $oldRedirects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $redirect): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><code><?php echo e($redirect->old_url); ?></code></td>
                        <td><code class="text-primary"><?php echo e($redirect->new_url); ?></code></td>
                        <td>
                            <span class="badge <?php echo e($redirect->status_code == 301 ? 'bg-success' : 'bg-warning'); ?>">
                                <?php echo e($redirect->status_code); ?>

                            </span>
                        </td>
                        <td>
                            <small class="text-muted">
                                <?php echo e($redirect->created_at->format('M d, Y')); ?>

                            </small>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.old-redirects.edit', $redirect->id)); ?>" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="<?php echo e(route('admin.old-redirects.destroy', $redirect->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this redirect?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-info-circle display-1 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">No old redirects found</p>
                            <small class="text-muted">You can create old redirects.</small>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        <?php echo e($oldRedirects->links()); ?>

    </div>
</div>
<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/old_redirects/index.blade.php ENDPATH**/ ?>