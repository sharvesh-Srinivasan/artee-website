@include('header')
<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">SEO Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">SEO Management</li>
            </ol>
         </nav>
      </div>
   </div>
    @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
   <div class="card shadow-sm rounded-4">

      <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"> <h3>Edit SEO for {{ $seo->page }}</h3> </h5>
          
      </div>
      <div class="card-body p-0">
          <form action="{{ route('admin.seo.update', $seo->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Page URL</label>
            <input type="text" name="page" value="{{ $seo->page }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $seo->title }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $seo->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Keywords</label>
            <input type="text" name="keywords" value="{{ $seo->keywords }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Canonical URL</label>
            <input type="text" name="canonical" value="{{ $seo->canonical }}" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update SEO</button>
    </form>
      </div>
   </div>
</div>

@include('footer')