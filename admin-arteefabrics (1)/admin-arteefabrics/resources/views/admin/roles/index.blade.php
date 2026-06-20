@include('header')

<style>
    .card-header-tabs .nav-link {
        color: #f8f9fa;
        border: 0;
    }
    .card-header-tabs .nav-link.active {
        color: #0d6efd !important;
        background-color: #f8f9fa !important;
        border-radius: 0.375rem 0.375rem 0 0;
        font-weight: bold;
    }
    .card-header-tabs .nav-link:hover {
        color: #fff;
    }
</style>

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Roles & Permissions Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Roles & Permissions</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Create Role
         </a>
      </div>
   </div>

   @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
   @endif

   @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
   @endif

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
         <ul class="nav nav-tabs card-header-tabs" id="rolesTabs" role="tablist">
            <li class="nav-item" role="presentation">
               <button class="nav-link active" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab">
                  <i class="bi bi-shield-check me-2"></i>Roles
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="permissions-tab" data-bs-toggle="tab" data-bs-target="#permissions" type="button" role="tab">
                  <i class="bi bi-key me-2"></i>Permissions
               </button>
            </li>
            <li class="nav-item" role="presentation">
               <button class="nav-link" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">
                  <i class="bi bi-people me-2"></i>User Assignments
               </button>
            </li>
         </ul>
      </div>
      <div class="card-body">
         <div class="tab-content" id="rolesTabsContent">
            <!-- Roles Tab -->
            <div class="tab-pane fade show active" id="roles" role="tabpanel">
               <div class="table-responsive">
                  <table class="table table-striped table-hover">
                     <thead class="table-dark">
                        <tr>
                           <th>Role Name</th>
                           <th>Permissions</th>
                           <th>Users Count</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($roles as $role)
                        <tr>
                           <td>
                              <strong>{{ ucfirst($role->name) }}</strong>
                           </td>
                           <td>
                              @if($role->permissions->count() > 0)
                                 <div class="d-flex flex-wrap gap-1">
                                    @foreach($role->permissions->take(3) as $permission)
                                       <span class="badge bg-info">{{ $permission->name }}</span>
                                    @endforeach
                                    @if($role->permissions->count() > 3)
                                       <span class="badge bg-secondary">+{{ $role->permissions->count() - 3 }} more</span>
                                    @endif
                                 </div>
                              @else
                                 <span class="text-muted">No permissions</span>
                              @endif
                           </td>
                           <td>
                              <span class="badge bg-primary">{{ $role->users_count ?? 0 }}</span>
                           </td>
                           <td>
                              <div class="btn-group btn-group-sm">
                                 <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i>
                                 </a>
                                 @if(($role->users_count ?? 0) == 0)
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="d-inline">
                                       @csrf
                                       @method('DELETE')
                                       <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this role?')">
                                          <i class="bi bi-trash"></i>
                                       </button>
                                    </form>
                                 @endif
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            </div>

            <!-- Permissions Tab -->
            <div class="tab-pane fade" id="permissions" role="tabpanel">
               <div class="row">
                  @foreach($permissions->groupBy(function($permission) {
                     return explode(' ', $permission->name)[0];
                  }) as $group => $groupPermissions)
                  <div class="col-md-6 col-lg-4 mb-4">
                     <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                           <h6 class="mb-0">{{ ucfirst($group) }}</h6>
                        </div>
                        <div class="card-body">
                           <div class="d-flex flex-column gap-1">
                              @foreach($groupPermissions as $permission)
                                 <span class="badge bg-light text-dark">{{ $permission->name }}</span>
                              @endforeach
                           </div>
                        </div>
                     </div>
                  </div>
                  @endforeach
               </div>
            </div>

            <!-- User Assignments Tab -->
            <div class="tab-pane fade" id="assignments" role="tabpanel">
               <div class="row mb-3">
                  <div class="col-md-6">
                     <h6>Assign Role to User</h6>
                     <form action="{{ route('admin.roles.assign') }}" method="POST" class="row g-2">
                        @csrf
                        <div class="col-md-5">
                           <select name="user_id" class="form-select" required>
                              <option value="">Select User</option>
                              @foreach($users as $user)
                                 <option value="{{ $user->id }}">{{ $user->username }} ({{ $user->email }})</option>
                              @endforeach
                           </select>
                        </div>
                        <div class="col-md-5">
                           <select name="role_id" class="form-select" required>
                              <option value="">Select Role</option>
                              @foreach($roles as $role)
                                 <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                              @endforeach
                           </select>
                        </div>
                        <div class="col-md-2">
                           <button type="submit" class="btn btn-primary w-100">Assign</button>
                        </div>
                     </form>
                  </div>
               </div>

               <div class="table-responsive">
                  <table class="table table-striped table-hover">
                     <thead class="table-dark">
                        <tr>
                           <th>User</th>
                           <th>Email</th>
                           <th>Roles</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($users as $user)
                        <tr>
                           <td>{{ $user->username }}</td>
                           <td>{{ $user->email }}</td>
                           <td>
                              @if($user->roles->count() > 0)
                                 <div class="d-flex flex-wrap gap-1">
                                    @foreach($user->roles as $role)
                                       <span class="badge bg-success">{{ ucfirst($role->name) }}</span>
                                    @endforeach
                                 </div>
                              @else
                                 <span class="text-muted">No roles assigned</span>
                              @endif
                           </td>
                           <td>
                              @if($user->roles->count() > 0)
                                 <div class="btn-group btn-group-sm">
                                    @foreach($user->roles as $role)
                                       <form action="{{ route('admin.roles.remove') }}" method="POST" class="d-inline">
                                          @csrf
                                          <input type="hidden" name="user_id" value="{{ $user->id }}">
                                          <input type="hidden" name="role_id" value="{{ $role->id }}">
                                          <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove {{ ucfirst($role->name) }} role from {{ $user->username }}?')">
                                             {{ ucfirst($role->name) }} <i class="bi bi-x"></i>
                                          </button>
                                       </form>
                                    @endforeach
                                 </div>
                              @endif
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

@include('footer') 