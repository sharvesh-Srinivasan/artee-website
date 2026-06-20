@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Add New Order Tracking</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('admin.order-tracking.index') }}">Order Tracking</a></li>
               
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
         <h5 class="mb-0">Order Tracking</h5>
      </div>
      <div class="card-body">
         <form action="{{ route('admin.order-tracking.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            

            <div class="mb-3">
    <label for="title" class="form-label">Order Title</label>
    <input type="text" oninput="callFunction()" class="form-control" id="order_title" name="order_title" value="{{ old('order_title', $orderTracking->order_title ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $orderTracking->description ?? '') }}</textarea>
</div>

<div class="mb-3" id="url_field">
    <label for="url" class="form-label">Login Title</label>
    <input type="text" class="form-control" id="login_title" name="login_title" value="{{ old('login_title', $orderTracking->login_title ?? '') }}" required>
</div>
<div class="mb-3">
    <label for="login_description" class="form-label">Login Description</label>
    <textarea class="form-control" id="login_description" name="login_description" rows="3" required>{{ old('login_description', $orderTracking->login_description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label for="order_image" class="form-label">Order Image</label>
    <input type="file" class="form-control" id="order_image" name="order_image" accept="image/*" required>
    <img id="preview_image" class="mt-2" src="{{url($orderTracking->order_image)}}" alt="Image Preview" style="max-width: 100px; height:100px;">
</div>

<button type="submit" class="btn btn-primary">Create Menu</button>
         </form>
      </div>
   </div>
   </div>
      </div>
</div>



@include('footer')


