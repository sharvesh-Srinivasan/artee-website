<?php echo $__env->make('../header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Invoices</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.orders')); ?>">All Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Invoices</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Invoice List</h5>
            <div class="d-flex gap-2 ms-auto">
                <span class="badge bg-light text-dark"><?php echo e(\App\Models\Order::count()); ?> Total Orders</span>
            </div>
        </div>

        <div class="card-body p-0">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Models\Order::count() > 0): ?>
                <?php echo $dataTable->table(['class' => 'table table-hover table-bordered mb-0 align-middle text-center', 'style' => 'width:100%'], true); ?>

            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Invoices Found</h4>
                    <p class="text-muted">There are no orders to display as invoices.</p>
                    <a href="<?php echo e(route('admin.orders')); ?>" class="btn btn-primary">
                        <i class="fas fa-shopping-cart me-2"></i>View Orders
                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
    <?php echo $dataTable->scripts(); ?>

    
    <script>
        function downloadInvoice(orderId) {
            if (confirm('Download invoice for order #' + orderId + '?')) {
                window.open('<?php echo e(url("/invoices")); ?>/' + orderId + '/download', '_blank');
            }
        }
        
        function emailInvoice(orderId) {
            // Get custom message from user
            
            
            if (confirm('Send invoice email for order #' + orderId + '?')) {
                // Show loading state
                const button = event.target.closest('a');
                const originalText = button.textContent;
                button.textContent = 'Sending...';
                button.disabled = true;
                
             
                // Send AJAX request to email invoice
                fetch('<?php echo e(url("/invoices")); ?>/' + orderId + '/email', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while sending the invoice email.');
                })
                .finally(() => {
                    // Restore button state
                    button.textContent = originalText;
                    button.disabled = false;
                });
            }
        }
        
        // Function to update invoice URL (for future use when PDF generation is implemented)
        function updateInvoiceUrl(orderId, invoiceUrl) {
            fetch('<?php echo e(url("/invoices")); ?>/' + orderId + '/url', {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    invoice_url: invoiceUrl
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Invoice URL updated successfully');
                    // Reload the DataTable to show the updated button
                    $('#invoices-table').DataTable().ajax.reload();
                } else {
                    console.error('Failed to update invoice URL:', data.message);
                }
            })
            .catch(error => {
                console.error('Error updating invoice URL:', error);
            });
        }
        
        // Function to send bulk emails (for future use)
        function sendBulkEmails(orderIds) {
            if (!orderIds || orderIds.length === 0) {
                alert('Please select orders to send emails to.');
                return;
            }
            
            
            
            if (confirm('Send invoice emails to ' + orderIds.length + ' customers?')) {
                fetch('<?php echo e(url("/invoices/bulk-email")); ?>', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        order_ids: orderIds,
                        
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(`Bulk email results:\n✅ Successful: ${data.successful}\n❌ Failed: ${data.failed}\n📊 Total: ${data.total}`);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while sending bulk emails.');
                });
            }
        }
        
        // Function to send order details email
        function sendOrderDetailsEmail(orderId) {
            const emailTypes = {
                'order_confirmation': 'Order Confirmation'
            };
            
            const selectedType = "order_confirmation";
            
            if (confirm(`Send ${emailTypes[selectedType]} email for order #${orderId}?`)) {
                // Show loading state
                const button = event.target.closest('a');
                const originalText = button.textContent;
                button.textContent = 'Sending...';
                button.disabled = true;
                
                // Prepare request data
                const requestData = {
                    email_type: selectedType
                };
                
                // Send AJAX request
                fetch('<?php echo e(url("/invoices")); ?>/' + orderId + '/order-email', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(requestData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while sending the order details email.');
                })
                .finally(() => {
                    // Restore button state
                    button.textContent = originalText;
                    button.disabled = false;
                });
            }
        }
        
        // Function to send bulk order details emails
        function sendBulkOrderDetailsEmails(orderIds) {
            if (!orderIds || orderIds.length === 0) {
                alert('Please select orders to send emails to.');
                return;
            }
            
            const emailTypes = {
                'order_confirmation': 'Order Confirmation'
            };
            
            const selectedType = 'order_confirmation';
            
            if (confirm(`Send ${emailTypes[selectedType]} emails to ${orderIds.length} customers?`)) {
                fetch('<?php echo e(url("/invoices/bulk-order-email")); ?>', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        order_ids: orderIds,
                        email_type: selectedType
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(`Bulk order email results:\n✅ Successful: ${data.successful}\n❌ Failed: ${data.failed}\n📊 Total: ${data.total}\n📧 Type: ${emailTypes[selectedType]}`);
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while sending bulk order emails.');
                });
            }
        }
        
        // Function to generate invoice PDF
        function generateInvoice(orderId) {
            if (confirm('Generate invoice PDF for order #' + orderId + '?')) {
                // Show loading state
                const button = event.target.closest('a');
                const originalText = button.textContent;
                button.textContent = 'Generating...';
                button.disabled = true;
                
                fetch('<?php echo e(url("/invoices")); ?>/' + orderId + '/generate', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✅ ' + data.message);
                        // Reload the page to show the new download button
                        location.reload();
                    } else {
                        alert('❌ ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('❌ An error occurred while generating the invoice PDF.');
                })
                .finally(() => {
                    // Restore button state
                    button.textContent = originalText;
                    button.disabled = false;
                });
            }
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('../footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/invoices/index.blade.php ENDPATH**/ ?>