<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">All Routes</h5>
        <a href="<?php echo e(route('admin.routes.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create New Route
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Name</th>
                        <th>Public URL</th>
                        <th>Component</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Sitemap</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($route->display_order); ?></td>
                        <td><strong><?php echo e($route->name); ?></strong></td>
                        <td><code><?php echo e($route->public_url); ?></code></td>
                        <td><small class="text-muted"><?php echo e($route->component_path); ?></small></td>
                        <td>
                            <span class="badge 
                                <?php if($route->route_type === 'static'): ?> bg-primary
                                <?php elseif($route->route_type === 'listing'): ?> bg-success
                                <?php else: ?> bg-info <?php endif; ?>">
                                <?php echo e(ucfirst($route->route_type)); ?>

                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo e($route->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                <?php echo e($route->is_active ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($route->include_in_sitemap): ?>
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small class="text-muted">(<?php echo e($route->sitemap_priority); ?>)</small>
                            <?php else: ?>
                                <i class="bi bi-dash text-muted"></i>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="<?php echo e(route('admin.routes.edit', $route->id)); ?>" 
                                   class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?php echo e(route('admin.routes.redirects', $route->id)); ?>" 
                                   class="btn btn-outline-success" title="Redirects">
                                    <i class="bi bi-arrow-repeat"></i>
                                </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($route->name !== 'home'): ?>
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="deleteRoute(<?php echo e($route->id); ?>)" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($route->name !== 'home'): ?>
                            <form id="delete-form-<?php echo e($route->id); ?>" 
                                  action="<?php echo e(route('admin.routes.destroy', $route->id)); ?>" 
                                  method="POST" class="d-none">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-1"></i>
                            <p class="mt-3">No routes found. Create your first route!</p>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function deleteRoute(id) {
    if (confirm('Are you sure you want to delete this route?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/routes/index.blade.php ENDPATH**/ ?>