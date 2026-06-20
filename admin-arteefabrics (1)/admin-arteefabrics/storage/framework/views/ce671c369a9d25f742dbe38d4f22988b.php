<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Category Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Categories</li>
            </ol>
         </nav>
      </div>
   </div>
   
   <div class="card shadow-sm">
      <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-tags me-2"></i>Categories List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <span class="badge bg-light text-dark">Total Categories: <span id="total-categories"><?php echo e($totalCategories); ?></span></span>
            <a href="<?php echo e(route('categories.create')); ?>" class="btn btn-primary btn-sm" title="Add Category">
               <i class="bi bi-plus"></i>
            </a>
         </div>
      </div>
      <div class="card-body p-3">
         <?php echo e($dataTable->table(['class' => 'table table-striped table-hover mb-0'])); ?>

      </div>
   </div>
</div>

<?php $__env->startPush('scripts'); ?>
   <?php echo e($dataTable->scripts()); ?>

   
   <script>
   $(document).ready(function() {
      console.log('Categories DataTable loaded');
      
      // Update total count after DataTable loads
      $('#categories-table').on('draw.dt', function() {
         var info = $('#categories-table').DataTable().page.info();
         $('#total-categories').text(info.recordsTotal);
      });
   });
   </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>