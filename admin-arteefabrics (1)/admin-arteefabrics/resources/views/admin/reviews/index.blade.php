@extends('layouts.app')
@section('title', 'Review Management')
@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Review Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reviews</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Customer Reviews</h5>
            <a href="{{ route('admin.reviews.create') }}" class="btn btn-primary float-end">Add New Review</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive p-3">
                {!! $dataTable->table(['class' => 'table table-hover table-bordered mb-0 align-middle text-center', 'style' => 'width:100%'], true) !!}
            </div>
        </div>
    </div>
</div>


@endsection 
@push('scripts')
<script>
    $(document).ready(function() {
        // Destroy existing DataTable if it exists to prevent reinitialization error
        if ($.fn.DataTable.isDataTable('#reviews-table')) {
            $('#reviews-table').DataTable().destroy();
        }
    });
</script>
{!! $dataTable->scripts() !!}
@endpush