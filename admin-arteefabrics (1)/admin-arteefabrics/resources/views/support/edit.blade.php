@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Edit Support Session</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('admin.menu.index') }}">Support</a></li>
               <li class="breadcrumb-item active" aria-current="page">Edit Session</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Back to Support</a>
      </div>
   </div>

   
   <div class="row">
        <div class="col-md-8 offset-md-2">
            
    

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
         <h5 class="mb-0">Edit Support Session</h5>
      </div>
      <div class="card-body">
         @if($errors->any())
      <div class="alert alert-danger">
         <ul class="mb-0">
            @foreach($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
         </ul>
      </div>
   @endif
   
         <form action="{{ route('admin.support.sessions.update',$menu->id) }}" method="POST">
            @csrf

            <div class="mb-3">
               <label for="icon" class="form-label">Icon</label>
               <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon',$menu->icon) }}" required>
            </div>
            <div class="mb-3">
               <label for="title" class="form-label">Session Title</label>
               <input type="text" class="form-control" id="title" name="title" value="{{ old('title',$menu->title) }}" required>
            </div>
            <div class="mb-3">
               <label for="description" class="form-label">Session Description</label>
               <input type="text" class="form-control" id="description" name="description" value="{{ old('description',$menu->description) }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Session</button>
         </form>
      </div>
   </div>
   </div>
      </div>
</div>

@include('footer')


