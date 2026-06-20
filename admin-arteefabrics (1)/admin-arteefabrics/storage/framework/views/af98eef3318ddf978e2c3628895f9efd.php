<?php $__env->startSection('title', 'Backup Management'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        .nav-tabs .nav-link {
            border-radius: 0.375rem 0.375rem 0 0;
            border: 1px solid transparent;
            color: #6c757d;
        }

        .nav-tabs .nav-link.active {
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
            color: #495057;
        }

        .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            color: #495057;
        }

        .tab-content {
            border: 1px solid #dee2e6;
            border-top: 0;
            padding: 2rem;
            background-color: #fff;
            border-radius: 0 0 0.375rem 0.375rem;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 0;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Backup Management</h3>
                            <div>
                                <button type="button" class="btn btn-primary me-2" onclick="createBackup()">
                                    <i class="fas fa-database"></i> Create Database Backup
                                </button>
                                <button type="button" class="btn btn-success" onclick="createFullBackup()">
                                    <i class="fas fa-archive"></i> Create Full Backup
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Tab Navigation -->
                        <ul class="nav nav-tabs mt-3" id="backupTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="database-tab" data-bs-toggle="tab"
                                    data-bs-target="#database" type="button" role="tab" aria-controls="database"
                                    aria-selected="true">
                                    <i class="fas fa-database"></i> Database Backup
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="full-tab" data-bs-toggle="tab" data-bs-target="#full"
                                    type="button" role="tab" aria-controls="full" aria-selected="false">
                                    <i class="fas fa-archive"></i> Full Backup
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="backupTabContent">
                            <!-- Database Backup Tab -->
                            <div class="tab-pane fade show active" id="database" role="tabpanel"
                                aria-labelledby="database-tab">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5><i class="fas fa-database text-primary"></i> Database Backups</h5>
                                    
                                </div>
                                <div id="database-backup-list">
                                    <!-- Database backup list will be loaded here -->
                                </div>
                            </div>

                            <!-- Full Backup Tab -->
                            <div class="tab-pane fade" id="full" role="tabpanel" aria-labelledby="full-tab">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5><i class="fas fa-archive text-success"></i> Full Backups</h5>
                                
                                </div>
                                <div id="full-backup-list">
                                    <!-- Full backup list will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <div id="loading" class="text-center d-none mt-4">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Processing backup...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this backup file?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        let deleteFilename = '';

        $(document).ready(function () {
            loadDatabaseBackups();
            loadFullBackups();

            // Initialize Bootstrap tabs
            var triggerTabList = [].slice.call(document.querySelectorAll('#backupTabs button'))
            triggerTabList.forEach(function (triggerEl) {
                var tabTrigger = new bootstrap.Tab(triggerEl)

                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault()
                    tabTrigger.show()
                })
            })
        });

        function createBackup() {
            $('#loading').removeClass('d-none');

            // Show loading on button
            const button = $('.card-header .btn-primary');
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating...');

            fetch('<?php echo e(route("admin.backup.create")); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Content-Type': 'application/json',
                }
            })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    }
                    return response.json();
                })
                .then(data => {
                    $('#loading').addClass('d-none');
                    button.prop('disabled', false).html('<i class="fas fa-database"></i> Create Database Backup');

                    if (data.success) {
                        showAlert('success', 'Database backup created successfully!');
                        loadDatabaseBackups();
                    } else {
                        showAlert('danger', 'Backup failed: ' + data.message);
                    }
                })
                .catch(error => {
                    $('#loading').addClass('d-none');
                    button.prop('disabled', false).html('<i class="fas fa-database"></i> Create Database Backup');
                    console.error('Error:', error);
                    showAlert('danger', 'An error occurred while creating backup.');
                });
        }

        function createFullBackup() {
            $('#loading').removeClass('d-none');

            // Show loading on button
            const button = $('.card-header .btn-success');
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating...');

            fetch('<?php echo e(route("admin.backup.create-full")); ?>', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Content-Type': 'application/json',
                }
            })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    }
                    return response.json();
                })
                .then(data => {
                    $('#loading').addClass('d-none');
                    button.prop('disabled', false).html('<i class="fas fa-archive"></i> Create Full Backup');

                    if (data.success) {
                        showAlert('success', 'Full backup created successfully!');
                        loadFullBackups();
                    } else {
                        showAlert('danger', 'Full backup failed: ' + data.message);
                    }
                })
                .catch(error => {
                    $('#loading').addClass('d-none');
                    button.prop('disabled', false).html('<i class="fas fa-archive"></i> Create Full Backup');
                    console.error('Error:', error);
                    showAlert('danger', 'An error occurred while creating full backup.');
                });
        }

        function refreshBackups() {
            loadBackups();
        }

        function refreshDatabaseBackups() {
            loadDatabaseBackups();
        }

        function refreshFullBackups() {
            loadFullBackups();
        }

        function cleanDatabaseBackups() {
            if (!confirm('Are you sure you want to clean old database backups?')) {
                return;
            }
            cleanBackups('database');
        }

        function cleanFullBackups() {
            if (!confirm('Are you sure you want to clean old full backups?')) {
                return;
            }
            cleanBackups('full');
        }

        function cleanBackups(type = null) {
            if (!type && !confirm('Are you sure you want to clean old backups?')) {
                return;
            }

            $('#loading').removeClass('d-none');

            const url = type ? `<?php echo e(route("admin.backup.clean")); ?>?type=${type}` : '<?php echo e(route("admin.backup.clean")); ?>';

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Content-Type': 'application/json',
                }
            })
                .then(response => {
                    if (response.redirected) {
                        window.location.href = response.url;
                    }
                    return response.json();
                })
                .then(data => {
                    $('#loading').addClass('d-none');
                    if (data.success) {
                        const message = type ? `Old ${type} backups cleaned successfully!` : 'Old backups cleaned successfully!';
                        showAlert('success', message);
                        if (type === 'database') {
                            loadDatabaseBackups();
                        } else if (type === 'full') {
                            loadFullBackups();
                        } else {
                            loadBackups();
                        }
                    } else {
                        showAlert('danger', 'Cleanup failed: ' + data.message);
                    }
                })
                .catch(error => {
                    $('#loading').addClass('d-none');
                    console.error('Error:', error);
                    showAlert('danger', 'An error occurred while cleaning backups.');
                });
        }

        function loadBackups() {
            loadDatabaseBackups();
            loadFullBackups();
        }

        function loadDatabaseBackups() {
            fetch('<?php echo e(route("admin.backup.list")); ?>?type=database')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderBackupList(data.backups, 'database-backup-list');
                    } else {
                        showAlert('danger', 'Failed to load database backups: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('danger', 'An error occurred while loading database backups.');
                });
        }

        function loadFullBackups() {
            fetch('<?php echo e(route("admin.backup.list")); ?>?type=full')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderBackupList(data.backups, 'full-backup-list');
                    } else {
                        showAlert('danger', 'Failed to load full backups: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('danger', 'An error occurred while loading full backups.');
                });
        }

        function renderBackupList(backups, containerId) {
            let html = '';

            if (backups.length === 0) {
                html = '<div class="alert alert-info">No backup files found.</div>';
            } else {
                html = `
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Filename</th>
                                                <th>Size</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            `;

                backups.forEach(backup => {
                    html += `
                                    <tr>
                                        <td>${backup.name}</td>
                                        <td>${backup.size}</td>
                                        <td>${backup.date}</td>
                                        <td>
                                            <a href="<?php echo e(route('admin.backup.download')); ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteBackup('${backup.name}')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                `;
                });

                html += '</tbody></table></div>';
            }

            $('#' + containerId).html(html);
        }

        function deleteBackup(filename) {
            deleteFilename = filename;
            $('#deleteModal').modal('show');
        }

        $('#confirmDelete').click(function () {
            if (deleteFilename) {
                fetch(`<?php echo e(url('/admin/backup/delete')); ?>/${deleteFilename}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Content-Type': 'application/json',
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlert('success', 'Backup deleted successfully!');
                            // Refresh both lists to ensure they're updated
                            loadDatabaseBackups();
                            loadFullBackups();
                        } else {
                            showAlert('danger', 'Failed to delete backup: ' + data.error);
                        }
                        $('#deleteModal').modal('hide');
                        deleteFilename = '';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('danger', 'An error occurred while deleting backup.');
                        $('#deleteModal').modal('hide');
                    });
            }
        });

        function refreshBackups() {
            loadBackups();
        }

        function showAlert(type, message) {
            const alertHtml = `
                            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                                ${message}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `;

            // Remove existing alerts
            $('.alert').remove();

            // Add new alert at the top of the card body
            $('.card-body').prepend(alertHtml);
        }
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/admin/admin-arteefabrics/resources/views/admin/backup/index.blade.php ENDPATH**/ ?>