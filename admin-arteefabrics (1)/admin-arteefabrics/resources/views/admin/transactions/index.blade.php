@extends('layouts.app')
@section('title', 'Transactions')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Transactions</h2>
    </div>
    <div class="card shadow-sm rounded-4">
        <div class="card-body">
            {!! $dataTable->table(['class' => 'table table-striped table-bordered w-100', 'style' => 'width:100%'], true) !!}
        </div>
    </div>
</div>

@endsection

@push('scripts')

{!! $dataTable->scripts() !!}
@endpush 