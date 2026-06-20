@include('header')

<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Invoices</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.orders') }}">All Orders</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Invoices</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Invoice List</h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark">{{ \App\Models\Order::count() }} Total Orders</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="text-center py-5">
                <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Invoices have been moved to a new location</h4>
                <p class="text-muted">You are being redirected to the new dynamic invoices page...</p>
                <a href="{{ route('admin.invoices.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-right me-2"></i>Go to Invoices
                </a>
            </div>
        </div>
    </div>
</div>

@include('../footer')

