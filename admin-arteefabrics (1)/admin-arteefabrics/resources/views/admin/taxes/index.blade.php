@extends('layouts.app')
@section('title', 'Tax Management')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Tax Management</h2>
        <a href="{{ route('taxes.create') }}" class="btn btn-primary">+ Add Tax</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="card shadow-sm rounded-4">
        <div class="card-body p-0">
            {!! $dataTable->table(['class' => 'table table-hover mb-0 align-middle w-100'], true) !!}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
@endpush 