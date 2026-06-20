@include('header')
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Menu Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Menu Management</li>
            </ol>
         </nav>
      </div>
   </div>
     @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
   <div class="card shadow-sm rounded-4">
      <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0 float-start">Menu Management </h5>
            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm float-end">Add New Menu</a>

      </div>
      <div class="card-body p-0">
          <table class="table">
        <thead>
            <tr>
                <th>Menu Name</th>
                <th>Menu URL</th>
                <th>Menu Type</th>
                <th>Sub Menus</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td>{{ $menu->title }}</td>
                <td>{{ $menu->url }}</td>
                <td>{{ $menu->menu_type }}</td>
                <td>
                    @if($menu->submenus)
                        <ul>
                            @foreach(json_decode($menu->submenus, true) as $submenu)
                                <li>{{ $submenu['title'] }} ({{ $submenu['url'] }})</li>
                            @endforeach
                        </ul>
                    @endif
                </td>
                <td>{{ $menu->created_at }}</td>
                <td>
                        <a href="{{ route('admin.menu.edit', $menu->id) }}" onClick="return confirm('Are you sure you want to edit this menu?');" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
      </div>
   </div>
</div>

@include('footer')