@extends('layouts.app')
@section('title', 'Blog Categories')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        .blog-category-status {
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
        }

        .datatable-action-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-4">
        <div class="row mb-3">
            <div class="col">
                <h1 class="h3">Blog Categories</h1>
            </div>
            <div class="col-auto">
                @can('create blog categories')
                    <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create Blog Category
                    </a>
                @endcan
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif


        <div class="card shadow-sm">
            <div class="card-body">
                {{ $dataTable->table(['class' => 'table table-bordered table-striped']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush