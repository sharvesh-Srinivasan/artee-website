<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Hero Slider Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Hero Sliders</li>
            </ol>
         </nav>
      </div>
   </div>
   
   <div class="card shadow-sm">
      <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-images me-2"></i>Hero Sliders List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <span class="badge bg-light text-dark">Total Sliders: <span id="total-sliders">-</span></span>
            <a href="<?php echo e(route('hero-sliders.create')); ?>" class="btn btn-primary btn-sm" title="Add Slider">
               <i class="bi bi-plus"></i>
            </a>
         </div>
      </div>
      <div class="card-body p-0">
         <div class="table-responsive">
            <table id="hero-sliders-table" class="table table-striped table-hover mb-0">
               <thead class="table-dark">
                  <tr>
                     <th width="10%">ID</th>
                     <th width="20%">Image</th>
                     <th width="30%">Title</th>
                     <th width="20%">Subtitle</th>
                     <th width="20%">Button Text</th>
                     
                     <th width="10%">Actions</th>
                  </tr>
               </thead>
            </table>
         </div>
      </div>
   </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    console.log('Hero Sliders page loaded - Manual DataTable');
    
    var table = $('#hero-sliders-table').DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: '<?php echo e(route("hero-sliders.data")); ?>',
            type: 'GET',
            dataSrc: function(json) {
                console.log('Hero Sliders AJAX Response received:', json);
                $('#total-sliders').text(json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'image' },
            { data: 'heading' },
            { data: 'subheading' },
            { data: 'button_text' },
            
            { data: 'actions' }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-danger" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Search sliders:",
            lengthMenu: "Show _MENU_ sliders per page",
            info: "Showing _START_ to _END_ of _TOTAL_ sliders",
            infoEmpty: "No sliders available",
            infoFiltered: "(filtered from _MAX_ total sliders)"
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            $('.dataTables_wrapper').addClass('p-3');
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/hero_sliders/index.blade.php ENDPATH**/ ?>