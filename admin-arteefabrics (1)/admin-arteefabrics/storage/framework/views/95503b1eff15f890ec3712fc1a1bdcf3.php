<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="mb-3">
    <h1>Contact</h1>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Contact Messages</h5>
        <p class="text-muted small mb-0">
            Manage contact messages submitted through the website.
        </p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Received At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($contact->name); ?></td>
                        <td><a href="mailto:<?php echo e($contact->email); ?>"><?php echo e($contact->email); ?></a></td>
                        <td><a href="tel:+<?php echo e($contact->phone); ?>"><?php echo e($contact->phone); ?></a></td>
                        <td><?php echo e(Str::limit($contact->message, 50)); ?></td>
                        <td>
                            <small class="text-muted">
                                <?php echo e($contact->created_at->format('M d, Y H:i')); ?>

                            </small>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-info-circle display-1 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">No contact messages found</p>
                            <small class="text-muted">You can manage contact messages here.</small>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contacts->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($contacts->links()); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/contacts/index.blade.php ENDPATH**/ ?>