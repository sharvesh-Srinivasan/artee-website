@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Edit Role: {{ ucfirst($role->name) }}</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles & Permissions</a></li>
               <li class="breadcrumb-item active" aria-current="page">Edit Role</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Roles
         </a>
      </div>
   </div>

   @if($errors->any())
      <div class="alert alert-danger">
         <ul class="mb-0">
            @foreach($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
         </ul>
      </div>
   @endif

   <div class="card shadow-sm">
      <div class="card-header bg-warning text-dark">
         <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Role Information</h5>
      </div>
      <div class="card-body">
         <form action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Role Name -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Basic Information</h6>
               </div>
               
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                     <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                     <div class="form-text">Enter a unique name for this role (e.g., admin, manager, editor)</div>
                  </div>
               </div>
            </div>

            <!-- Permissions -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Permissions</h6>
                  <div class="row">
                     @foreach($permissions->groupBy(function($permission) {
                        return explode(' ', $permission->name)[0];
                     }) as $group => $groupPermissions)
                     <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card border-primary">
                           <div class="card-header bg-primary text-white">
                              <div class="form-check">
                                 <input class="form-check-input" type="checkbox" id="group_{{ $group }}" 
                                        onchange="toggleGroup('{{ $group }}', this.checked)">
                                 <label class="form-check-label" for="group_{{ $group }}">
                                    {{ ucfirst($group) }}
                                 </label>
                              </div>
                           </div>
                           <div class="card-body">
                              <div class="d-flex flex-column gap-2">
                                 @foreach($groupPermissions as $permission)
                                    <div class="form-check">
                                       <input class="form-check-input permission-checkbox" type="checkbox" 
                                              id="permission_{{ $permission->id }}" name="permissions[]" 
                                              value="{{ $permission->id }}" 
                                              data-group="{{ $group }}"
                                              {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                       <label class="form-check-label" for="permission_{{ $permission->id }}">
                                          {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                       </label>
                                    </div>
                                 @endforeach
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach
                  </div>
               </div>
            </div>

            <!-- Submit Buttons -->
            <div class="row">
               <div class="col-12">
                  <div class="d-flex justify-content-end gap-2">
                     <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                     <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-circle me-2"></i>Update Role
                     </button>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

@push('scripts')
<script>
function toggleGroup(group, checked) {
    const checkboxes = document.querySelectorAll(`input[data-group="${group}"]`);
    checkboxes.forEach(checkbox => {
        checkbox.checked = checked;
    });
}

// Update group checkbox when individual permissions change
document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const group = this.dataset.group;
        const groupCheckbox = document.getElementById(`group_${group}`);
        const groupPermissions = document.querySelectorAll(`input[data-group="${group}"]`);
        const checkedPermissions = document.querySelectorAll(`input[data-group="${group}"]:checked`);
        
        if (checkedPermissions.length === 0) {
            groupCheckbox.checked = false;
            groupCheckbox.indeterminate = false;
        } else if (checkedPermissions.length === groupPermissions.length) {
            groupCheckbox.checked = true;
            groupCheckbox.indeterminate = false;
        } else {
            groupCheckbox.checked = false;
            groupCheckbox.indeterminate = true;
        }
    });
});

// Initialize group checkboxes on page load
document.addEventListener('DOMContentLoaded', function() {
    const groups = new Set();
    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
        groups.add(checkbox.dataset.group);
    });
    
    groups.forEach(group => {
        const groupCheckbox = document.getElementById(`group_${group}`);
        const groupPermissions = document.querySelectorAll(`input[data-group="${group}"]`);
        const checkedPermissions = document.querySelectorAll(`input[data-group="${group}"]:checked`);
        
        if (checkedPermissions.length === 0) {
            groupCheckbox.checked = false;
            groupCheckbox.indeterminate = false;
        } else if (checkedPermissions.length === groupPermissions.length) {
            groupCheckbox.checked = true;
            groupCheckbox.indeterminate = false;
        } else {
            groupCheckbox.checked = false;
            groupCheckbox.indeterminate = true;
        }
    });
});
</script>
@endpush

@include('footer') 