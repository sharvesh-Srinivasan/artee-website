@extends('layouts.app')
@section('title', 'Add Tax')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow rounded-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Add State Tax</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('taxes.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" id="state" class="form-control @error('state') is-invalid @enderror" value="{{ old('state') }}" required>
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tax" class="form-label">Tax (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="tax" id="tax" class="form-control @error('tax') is-invalid @enderror" value="{{ old('tax') }}" required>
                            @error('tax')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('taxes.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">Add Tax</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 