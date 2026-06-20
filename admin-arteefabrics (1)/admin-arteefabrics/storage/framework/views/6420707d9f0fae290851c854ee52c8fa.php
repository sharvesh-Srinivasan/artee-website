<?php $__env->startSection('title', 'Blog Posts'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
    .blog-post-status {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.875rem;
    }
    .datatable-action-btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Blog Posts</h1>
        </div>
        <div class="col-auto">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create blog posts')): ?>
                <a href="<?php echo e(route('admin.blog-posts.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Create Blog Post
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    
    <div class="card shadow-sm">
        <div class="card-body">
            <?php echo e($dataTable->table(['class' => 'table table-bordered table-striped'])); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Destroy existing DataTable if it exists
    if ($.fn.DataTable.isDataTable('#blog-posts-table')) {
        $('#blog-posts-table').DataTable().destroy();
    }
    
    // Initialize DataTable with client-side processing for testing
    $('#blog-posts-table').DataTable({
        processing: true,
        serverSide: false, // Use client-side processing
        ajax: {
            url: '<?php echo e(route("admin.blog-posts.data")); ?>',
            type: 'GET',
            dataSrc: 'data', // Specify the data source
            error: function (xhr, error, thrown) {
                console.error('DataTables error:', error);
                console.error('Response:', xhr.responseText);
            }
        },
        columns: [
            {data: 'id', name: 'id'},
            {data: 'title', name: 'title'},
            {data: 'status', name: 'status'},
            {data: 'published_at', name: 'published_at'},
            {data: 'user', name: 'user'},
            {data: 'actions', name: 'actions', orderable: false, searchable: false}
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        responsive: true
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/blog_posts/index.blade.php ENDPATH**/ ?>