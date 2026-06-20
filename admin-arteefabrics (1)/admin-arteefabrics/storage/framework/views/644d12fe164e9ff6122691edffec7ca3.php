<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Product Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>

<div class="mb-3">
    <form action="<?php echo e(route('admin.products.import.csv')); ?>" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
        <?php echo csrf_field(); ?>
        <input type="file" name="csv_file" accept=".xlsx,.xls" class="form-control" required>
        <button type="submit" class="btn btn-primary btn-sm">Bulk Upload XLSX</button>
        <a href="<?php echo e(route('admin.products.export.csv')); ?>" class="btn btn-outline-secondary btn-sm">Download Sample XLSX</a>
    </form>
</div>


    <div class="card shadow-sm">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-box me-2"></i>Product List</h5>
            <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
                <a href="<?php echo e(route('admin.products.export.csv')); ?>" class="btn btn-success btn-sm">Export All Products (XLSX)</a>
                <span class="badge bg-light text-dark">Total Products: <span id="total-products">-</span></span>
                <a href="<?php echo e(route('product.create')); ?>" class="btn btn-primary btn-sm" title="Add Product">
                    <i class="bi bi-plus"></i>
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="products-table" class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">Image</th>
                            <th width="25%">Title</th>
                            <th width="10%">Price</th>
                            <th width="10%">Stock</th>
                            <th width="10%">Status</th>
                            <th width="15%">Actions</th>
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
    console.log('Products page loaded - Manual DataTable');
    
    var table = $('#products-table').DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: '<?php echo e(route("products.data")); ?>',
            type: 'GET',
            dataSrc: function(json) {
                console.log('Products AJAX Response received:', json);
                $('#total-products').text(json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'image' },
            { data: 'title' },
            { data: 'price_formatted' },
            { data: 'stock_editable' },
            { data: 'status_badge' },
            { data: 'actions' }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-info" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Search products:",
            lengthMenu: "Show _MENU_ products per page",
            info: "Showing _START_ to _END_ of _TOTAL_ products",
            infoEmpty: "No products available",
            infoFiltered: "(filtered from _MAX_ total products)"
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            $('.dataTables_wrapper').addClass('p-3');
        }
    });

    // Inline stock editing
    $('#products-table').on('change', '.stock-input', function() {
        var input = $(this);
        var productId = input.data('id');
        var newStock = input.val();
        var originalValue = input.attr('data-original') || input.val();

        // Show loading state
        input.prop('disabled', true);
        input.css('opacity', '0.6');

        $.ajax({
            url: '<?php echo e(route("products.update.stock")); ?>',
            method: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                product_id: productId,
                stock: newStock
            },
            success: function(response) {
                if(response.success) {
                    // Show success feedback
                    input.css('border-color', '#28a745');
                    input.attr('data-original', newStock);
                    
                    setTimeout(function() {
                        input.css('border-color', '');
                    }, 2000);
                } else {
                    // Revert to original value
                    input.val(originalValue);
                }
            },
            error: function(xhr) {
                // Revert to original value
                input.val(originalValue);
            },
            complete: function() {
                input.prop('disabled', false);
                input.css('opacity', '1');
            }
        });
    });

    // Store original value on focus
    $('#products-table').on('focus', '.stock-input', function() {
        $(this).attr('data-original', $(this).val());
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2024&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer--><?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/product-management.blade.php ENDPATH**/ ?>