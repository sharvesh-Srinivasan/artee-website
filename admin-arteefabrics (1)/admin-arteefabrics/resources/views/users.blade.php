@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">User Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Users</li>
            </ol>
         </nav>
      </div>
   </div>
   
   <div class="card shadow-sm">
      <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-people me-2"></i>Users List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <span class="badge bg-light text-dark">Total Users: <span id="total-users">-</span></span>
            <a href="#" class="btn btn-primary btn-sm" title="Add User">
               <i class="bi bi-plus"></i>
            </a>
         </div>
      </div>
      <div class="card-body p-0">
         <div class="table-responsive">
            <table id="users-table" class="table table-striped table-hover mb-0">
               <thead class="table-dark">
                  <tr>
                     <th width="10%">ID</th>
                     <th width="20%">Name</th>
                     <th width="25%">Email</th>
                     <th width="15%">Phone</th>
                     <th width="10%">Status</th>
                     <th width="10%">Joined</th>
                     <th width="10%">Actions</th>
                  </tr>
               </thead>
            </table>
         </div>
      </div>
   </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Users page loaded - Manual DataTable');
    
    var table = $('#users-table').DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: '{{ route("users.data") }}',
            type: 'GET',
            dataSrc: function(json) {
                console.log('Users AJAX Response received:', json);
                $('#total-users').text(json.recordsTotal);
                return json.data;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'status_badge' },
            { data: 'created_at' },
            { data: 'actions' }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 25,
        language: {
            processing: '<div class="spinner-border text-warning" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Search users:",
            lengthMenu: "Show _MENU_ users per page",
            info: "Showing _START_ to _END_ of _TOTAL_ users",
            infoEmpty: "No users available",
            infoFiltered: "(filtered from _MAX_ total users)"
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
@endpush

@include('footer')

