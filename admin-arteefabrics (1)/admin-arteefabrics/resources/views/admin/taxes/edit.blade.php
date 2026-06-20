@extends('layouts.app')
@section('title', 'Edit Tax')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow rounded-4">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit State Tax</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('taxes.update', $tax) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" id="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state', $tax->state) }}" required>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tax" class="form-label">Tax (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="tax" id="tax" class="form-control @error('tax') is-invalid @enderror" value="{{ old('tax', $tax->tax) }}" required>
                            @error('tax')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('taxes.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-warning">Update Tax</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 