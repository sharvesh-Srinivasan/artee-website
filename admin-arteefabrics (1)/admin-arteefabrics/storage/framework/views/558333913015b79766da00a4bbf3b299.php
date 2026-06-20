<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Shipping Zone Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Shipping Zones</li>
            </ol>
         </nav>
      </div>
   </div>
   
   <div class="card shadow-sm">
      <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Shipping Zones List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <span class="badge bg-light text-dark">Total Zones: <span id="total-zones">-</span></span>
            <a href="<?php echo e(route('shipping-zones.create')); ?>" class="btn btn-primary btn-sm" title="Add Zone">
               <i class="bi bi-plus"></i>
            </a>
         </div>
      </div>
      <div class="card-body p-0">
         <div class="table-responsive">
            <table id="shipping-zones-table" class="table table-striped table-hover mb-0">
               <thead class="table-dark">
                  <tr>
                     <th width="10%">ID</th>
                     <th width="25%">Zone Name</th>
                     <th width="20%">Shipping Rate</th>
                     <th width="20%">Pin codes</th>
                     <th width="10%">Status</th>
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
    console.log('Shipping Zones page loaded - Manual DataTable');
    
    var table = $('#shipping-zones-table').DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: '<?php echo e(route("shipping-zones.data")); ?>',
            type: 'GET',
            dataSrc: function(json) {
                console.log('Shipping Zones AJAX Response received:', json);
                $('#total-zones').text(json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'shipping_rate' },
            { data: 'regions' },
            { data: 'status_badge' },
            { data: 'actions' }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Search zones:",
            lengthMenu: "Show _MENU_ zones per page",
            info: "Showing _START_ to _END_ of _TOTAL_ zones",
            infoEmpty: "No zones available",
            infoFiltered: "(filtered from _MAX_ total zones)"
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

<?php /**PATH /var/www/html/admin/admin-arteefabrics/resources/views/admin/shipping_zones/index.blade.php ENDPATH**/ ?>