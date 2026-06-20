<?php $__env->startSection('title', 'Review Management'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Review Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reviews</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Customer Reviews</h5>
            <a href="<?php echo e(route('admin.reviews.create')); ?>" class="btn btn-primary float-end">Add New Review</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <?php echo $dataTable->table(['class' => 'table table-hover table-bordered mb-0 align-middle text-center', 'style' => 'width:100%'], true); ?>

            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?> 
<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        // Destroy existing DataTable if it exists to prevent reinitialization error
        if ($.fn.DataTable.isDataTable('#reviews-table')) {
            $('#reviews-table').DataTable().destroy();
        }
    });
</script>
<?php echo $dataTable->scripts(); ?>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/reviews/index.blade.php ENDPATH**/ ?>