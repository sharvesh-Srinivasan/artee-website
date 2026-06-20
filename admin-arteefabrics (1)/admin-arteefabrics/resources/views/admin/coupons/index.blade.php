@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Coupon Management</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item active" aria-current="page">Coupons</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('coupons.create') }}" class="btn btn-primary">+ Add Coupon</a>
      </div>
   </div>
   
   @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
   @endif

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
         <h5 class="mb-0"><i class="bi bi-ticket-perforated me-2"></i>Coupons List</h5>
         <div class="header-actions d-flex align-items-center ms-auto justify-content-end gap-2">
            <span class="badge bg-light text-dark">Total Coupons: <span id="total-coupons">-</span></span>
         </div>
      </div>
      <div class="card-body">
         {{ $dataTable->table() }}
      </div>
   </div>
</div>

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush

@include('footer') 