<?php echo $__env->make('header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">User Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary">+ Add User</a>
      </div>
   </div>
   
   <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
      <div class="alert alert-success"><?php echo e(session('success')); ?></div>
   <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-people me-2"></i>Users Management</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <a href="<?php echo e(route('admin.users.export.csv')); ?>" class="btn btn-success btn-sm">Export All Users (CSV)</a>
            <span class="badge bg-light text-dark">Total: <span id="total-count">-</span></span>
         </div>
      </div>
      <div class="card-body">
         <!-- Tabs Navigation -->
         <ul class="nav nav-tabs mb-3" id="userTabs" role="tablist">
            <li class="nav-item" role="presentation">
               <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users" type="button" role="tab" aria-controls="users" aria-selected="true">
                  <i class="bi bi-person"></i> Users
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="admins-tab" data-bs-toggle="tab" data-bs-target="#admins" type="button" role="tab" aria-controls="admins" aria-selected="false">
                  <i class="bi bi-person-badge"></i> Admins
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="superadmins-tab" data-bs-toggle="tab" data-bs-target="#superadmins" type="button" role="tab" aria-controls="superadmins" aria-selected="false">
                  <i class="bi bi-shield-check"></i> Super Admins
               </button>
            </li>
         </ul>

         <!-- Tabs Content -->
         <div class="tab-content" id="userTabsContent">
            <!-- Users Tab -->
            <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
               <table class="table table-striped table-hover" id="users-table">
                  <thead>
                     <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
               </table>
            </div>

            <!-- Admins Tab -->
            <div class="tab-pane fade" id="admins" role="tabpanel" aria-labelledby="admins-tab">
               <table class="table table-striped table-hover" id="admins-table">
                  <thead>
                     <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
               </table>
            </div>

            <!-- Super Admins Tab -->
            <div class="tab-pane fade" id="superadmins" role="tabpanel" aria-labelledby="superadmins-tab">
               <table class="table table-striped table-hover" id="superadmins-table">
                  <thead>
                     <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
   let usersTable, adminsTable, superAdminsTable;

   // Initialize Users DataTable (active tab)
   usersTable = $('#users-table').DataTable({
      processing: true,
      serverSide: true,
      ajax: '<?php echo e(route("users.users-data")); ?>',
      columns: [
         { data: 'id', name: 'id' },
         { data: 'name', name: 'name' },
         { data: 'email', name: 'email' },
         { data: 'phone', name: 'phone' },
         { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
         { data: 'created_at', name: 'created_at' },
         { data: 'actions', name: 'actions', orderable: false, searchable: false }
      ],
      responsive: true,
      initComplete: function(settings, json) {
         if (json && json.recordsTotal !== undefined) {
            $('#total-count').text(json.recordsTotal);
         }
      }
   });

   // Handle tab switching
   $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
      let target = $(e.target).attr('data-bs-target');
      
      if (target === '#users') {
         if (usersTable) {
            usersTable.columns.adjust().responsive.recalc();
            let info = usersTable.page.info();
            $('#total-count').text(info.recordsTotal);
         }
      } else if (target === '#admins') {
         // Initialize Admins DataTable on first click
         if (!adminsTable) {
            adminsTable = $('#admins-table').DataTable({
               processing: true,
               serverSide: true,
               ajax: '<?php echo e(route("users.admins-data")); ?>',
               columns: [
                  { data: 'id', name: 'id' },
                  { data: 'name', name: 'name' },
                  { data: 'email', name: 'email' },
                  { data: 'phone', name: 'phone' },
                  { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
                  { data: 'created_at', name: 'created_at' },
                  { data: 'actions', name: 'actions', orderable: false, searchable: false }
               ],
               responsive: true,
               initComplete: function(settings, json) {
                  if (json && json.recordsTotal !== undefined) {
                     $('#total-count').text(json.recordsTotal);
                  }
               }
            });
         } else {
            adminsTable.columns.adjust().responsive.recalc();
            let info = adminsTable.page.info();
            $('#total-count').text(info.recordsTotal);
         }
      } else if (target === '#superadmins') {
         // Initialize Super Admins DataTable on first click
         if (!superAdminsTable) {
            superAdminsTable = $('#superadmins-table').DataTable({
               processing: true,
               serverSide: true,
               ajax: '<?php echo e(route("users.superadmins-data")); ?>',
               columns: [
                  { data: 'id', name: 'id' },
                  { data: 'name', name: 'name' },
                  { data: 'email', name: 'email' },
                  { data: 'phone', name: 'phone' },
                  { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
                  { data: 'created_at', name: 'created_at' },
                  { data: 'actions', name: 'actions', orderable: false, searchable: false }
               ],
               responsive: true,
               initComplete: function(settings, json) {
                  if (json && json.recordsTotal !== undefined) {
                     $('#total-count').text(json.recordsTotal);
                  }
               }
            });
         } else {
            superAdminsTable.columns.adjust().responsive.recalc();
            let info = superAdminsTable.page.info();
            $('#total-count').text(info.recordsTotal);
         }
      }
   });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/users/index.blade.php ENDPATH**/ ?>