@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Add New Menu</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('admin.menu.index') }}">Menu</a></li>
               <li class="breadcrumb-item active" aria-current="page">Add Menu</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Back to Menu</a>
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
   <div class="row">
        <div class="col-md-8 offset-md-2">
            
    

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
         <h5 class="mb-0">Create New Menu</h5>
      </div>
      <div class="card-body">
         <form action="{{ route('admin.menu.store') }}" method="POST">
            @csrf
            

            <div class="mb-3">
    <label for="title" class="form-label">Menu Title</label>
    <input type="text" oninput="callFunction()" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
</div>

<div class="mb-3">
    <label for="menu_type" class="form-label">Menu Type</label>
    <select class="form-control" id="menu_type" name="menu_type" required>
        <option value="main" selected>Main Menu</option>
        <option value="sub">Sub Menu</option>
    </select>
</div>

<div class="mb-3" id="url_field">
    <label for="url" class="form-label">Menu URL</label>
    <input type="text" class="form-control" id="url" name="url" value="{{ old('url') }}" required>
</div>

<div id="submenu_container" style="display: none;">
    <div class="mb-3">
        <label class="form-label">Sub Menus</label>
        <div id="submenus_list"></div>
        <button type="button" class="btn btn-sm btn-secondary mt-2" id="add_submenu">Add Sub Menu</button>
    </div>
</div>

<button type="submit" class="btn btn-primary">Create Menu</button>
         </form>
      </div>
   </div>
   </div>
      </div>
</div>

<script>
    function callFunction(){
        var title = document.getElementById("title").value;
        var url = document.getElementById("url");
        if (title == 'home' || title == 'Home') {
            url.value = '/';
        } else if (title) {
            url.value = title.toLowerCase().replace(/ /g, '-');
        } else {
            url.value = '';
        }
    }
document.addEventListener('DOMContentLoaded', function() {
    const menuType = document.getElementById('menu_type');
    const urlField = document.getElementById('url_field');
    const submenuContainer = document.getElementById('submenu_container');
    const submenusList = document.getElementById('submenus_list');
    const addSubmenuBtn = document.getElementById('add_submenu');
    
    // Toggle fields based on menu type
    menuType.addEventListener('change', function() {
        if (this.value === 'sub') {
            urlField.style.display = 'none';
            submenuContainer.style.display = 'block';
        } else {
            urlField.style.display = 'block';
            submenuContainer.innerHTML = '';
            submenuContainer.style.display = 'none';
        }
    });
    
    // Add submenu field
    addSubmenuBtn.addEventListener('click', function() {
        const submenuId = Date.now(); // Unique ID for each submenu
        const submenuDiv = document.createElement('div');
        submenuDiv.className = 'submenu-item mb-2 d-flex align-items-center';
        submenuDiv.innerHTML = `
            <input type="text" class="form-control me-2" name="submenus_title[]" placeholder="Submenu Title" required>
            <input type="text" class="form-control me-2" name="submenus_url[]" placeholder="Submenu URL" required>
            <button type="button" class="btn btn-sm btn-danger remove-submenu">Remove</button>
        `;
        submenusList.appendChild(submenuDiv);
    });
    
    // Remove submenu field
    submenusList.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-submenu')) {
            e.target.closest('.submenu-item').remove();
        }
    });
});
</script>


@include('footer')


