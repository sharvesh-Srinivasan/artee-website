{{-- filepath: d:\laragon\laragon\www\admin-arteefabrics\resources\views\admin\page_urls\edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2>Edit Page URL</h2>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('page-urls.update', $url->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="type" class="form-label">Page Name</label>
                            <input type="text" name="type" id="type" disabled class="form-control" value="{{ old('type', $url->type) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="url" class="form-label">URL</label>
                            <input type="text" name="url" id="url" class="form-control" value="{{ old('url', $url->url) }}">
                            @error('url')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('page-urls.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection