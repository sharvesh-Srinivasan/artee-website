<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Order Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Orders</li>
            </ol>
         </nav>
      </div>
   </div>
   
   <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
      <div class="alert alert-success"><?php echo e(session('success')); ?></div>
   <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
   
   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i>Order List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <a href="<?php echo e(route('admin.orders.export.csv')); ?>" class="btn btn-success btn-sm">Export All Orders (CSV)</a>
            <div class="text-end">
                <span class="badge bg-light text-dark">Total Orders: <span id="total-orders">-</span></span>
            </div>
         </div>
      </div>
      <div class="card-body p-0">
         <div class="row mb-3 my-3">
            <div class="col-md-3">
               <input type="date" id="from_date" class="form-control" placeholder="From Date">
            </div>
            <div class="col-md-3">
               <input type="date" id="to_date" class="form-control" placeholder="To Date">
            </div>
            <div class="col-md-3">
               <button id="filter" class="btn btn-primary">Filter</button>
               <button id="reset" class="btn btn-secondary">Reset</button>
            </div>
         </div>

         <div class="table-responsive">
            <table id="orders-table" class="table table-striped table-hover mb-0">
               <thead class="table-dark">
                  <tr>
                     <th width="5%">#</th>
                     <th width="10%">Order ID</th>
                     <th width="15%">Customer</th>
                     <th width="10%">City</th>
                     <th width="20%">Products</th>
                     <th width="8%">Qty</th>
                     <th width="10%">Total</th>
                     <th width="8%">Payment</th>
                     <th width="8%">Status</th>
                     <th width="10%">Date</th>
                     <th width="6%">Actions</th>
                  </tr>
               </thead>
            </table>
         </div>
      </div>
   </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusUpdateModal" tabindex="-1" aria-labelledby="statusUpdateModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="statusUpdateModalLabel">Update Order Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <form id="statusUpdateForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="modal-body">
               <div class="mb-3">
                  <label for="order_status" class="form-label">Order Status</label>
                  <select class="form-select" id="order_status" name="order_status" required>
                     <option value="pending">Pending</option>
                     <option value="processing">Processing</option>
                     <option value="completed">Completed</option>
                     <option value="cancelled">Cancelled</option>
                  </select>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
         </form>
      </div>
   </div>
</div>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>
<script>




$(document).ready(function() {
    var table = $('#orders-table').DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: '<?php echo e(route("orders.data")); ?>',
            type: 'GET',
            data: function(d) {
                d.from_date = $('#from_date').val();
                d.to_date = $('#to_date').val();
            },
            dataSrc: function(json) {
                console.log('AJAX Response received:', json);
                $('#total-orders').text(json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'order_id' },
            { data: 'customer_name' },
            { data: 'city' },
            { data: 'product_names' },
            { data: 'product_quantities' },
            { data: 'total_amount_formatted' },
            { data: 'payment_method_formatted' },
            { data: 'status_badge' },
            { data: 'created_at' },
            { data: 'actions' }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Search orders:",
            lengthMenu: "Show _MENU_ orders per page",
            info: "Showing _START_ to _END_ of _TOTAL_ orders",
            infoEmpty: "No orders available",
            infoFiltered: "(filtered from _MAX_ total orders)"
        },
       
        initComplete: function() {
            $('.dataTables_wrapper').addClass('p-3');
        }
    });

    // Filter button click
$('#filter').on('click', function () {
    table.draw();
});

// Reset filter
$('#reset').on('click', function () {
    $('#from_date').val('');
    $('#to_date').val('');
    table.draw();
});
});

// Function to update order status
function updateOrderStatus(orderId) {
    // Set the form action URL using the correct route with parameter
    $('#statusUpdateForm').attr('action', '<?php echo e(route("admin.orders.updateStatus", ":id")); ?>'.replace(':id', orderId));
    
    // Fetch current order status from the DataTable row
    var table = $('#orders-table').DataTable();
    var row = table.row(function(idx, data, node) {
        return data.id == orderId;
    });
    
    if (row.length > 0) {
        var orderData = row.data();
        // Extract status from the status badge HTML
        var statusText = $(orderData.status_badge).text().toLowerCase();
        
        // Set the current status as selected
        $('#order_status').val(statusText);
    }
    
    // Show the modal
    $('#statusUpdateModal').modal('show');
}

// Handle form submission
$('#statusUpdateForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: $(this).attr('action'),
        method: 'PATCH',
        data: $(this).serialize(),
        success: function(response) {
            $('#statusUpdateModal').modal('hide');
            
            
            // Show success message
            $('<div class="alert alert-success">Order status updated successfully.</div>')
                .insertBefore('.card')
                .delay(3000)
                .fadeOut();
            
            // Reload the DataTable
            $('#orders-table').DataTable().ajax.reload();
        },
        error: function(xhr) {
            alert('Error updating order status. Please try again.');
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/orders.blade.php ENDPATH**/ ?>