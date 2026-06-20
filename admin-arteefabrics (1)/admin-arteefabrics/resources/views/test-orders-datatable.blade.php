@include('header')

<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Test Orders DataTable</h1>
            <p>This is a test page to verify the orders DataTable is working correctly.</p>
        </div>
    </div>
    
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Orders DataTable Test</h5>
        </div>
        <div class="card-body p-0">
            {{ $dataTable->table() }}
        </div>
    </div>
</div>

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush

@include('footer') 