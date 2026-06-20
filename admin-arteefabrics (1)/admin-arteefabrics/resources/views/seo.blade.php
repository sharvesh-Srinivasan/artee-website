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
         <h5 class="mb-0">SEO Management </h5>

      </div>
      <div class="card-body p-0">
          <table class="table">
        <thead>
            <tr>
                <th>Page</th>
                <th>Title</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($seoEntries as $seo)
                <tr>
                    <td>{{ $seo->page }}</td>
                    <td>{{ $seo->title }}</td>
                    <td>
                        <a href="{{ route('admin.seo.edit', $seo->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
      </div>
   </div>
</div>

@include('footer')