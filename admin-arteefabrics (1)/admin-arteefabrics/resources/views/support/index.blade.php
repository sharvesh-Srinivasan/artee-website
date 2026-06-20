@include('header')
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Support Sessions</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Support Sessions</li>
            </ol>
         </nav>
      </div>
   </div>
     @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
   <div class="card shadow-sm rounded-4">
      <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0 float-start">Support Sessions</h5>
            <a href="{{ route('admin.support.sessions.create') }}" class="btn btn-primary btn-sm float-end">Add New Support Session</a>

      </div>
      <div class="card-body p-0">
          <table class="table">
        <thead>
            <tr>
                <th>Session Title</th>
                <th>Session Description</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($menus as $menu)
            <tr>
                <td>{{ $menu->title }}</td>
                <td>{{ $menu->description }}</td>
                <td>{{ $menu->created_at }}</td>
                <td>
                        <a href="{{ route('admin.support.sessions.edit', $menu->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.support.sessions.destroy', $menu->id) }}" method="POST" style="display:inline;">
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