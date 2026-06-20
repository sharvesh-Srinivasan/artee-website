@include('header')
<div class="mb-3">
    <a href="{{ route('admin.old-redirects.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Old Redirects
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        @if(isset($oldRedirect))
        <form action="{{ route('admin.old-redirects.update', $oldRedirect->id) }}" method="POST">
            @csrf
            @method('PUT')
        @else
        <form action="{{ route('admin.old-redirects.store') }}" method="POST">
            @csrf
        @endif

        <div class="mb-3">
            <label for="old_url" class="form-label">Old URL</label>
            <input type="text" class="form-control @error('old_url') is-invalid @enderror" id="old_url" name="old_url" value="{{ old('old_url', $oldRedirect->old_url ?? '') }}" placeholder="/old-url-path" required>
            @error('old_url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Enter the old URL path (e.g., /old-url-path).</div>
        </div>

        <div class="mb-3">
            <label for="new_url" class="form-label">New URL</label>
            <input type="text" class="form-control @error('new_url') is-invalid @enderror" id="new_url" name="new_url" value="{{ old('new_url', $oldRedirect->new_url ?? '') }}" placeholder="/new-url-path" required>
            @error('new_url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Enter the new URL path (e.g., /new-url-path).</div>
        </div>

        <div class="mb-3">
            <label for="status_code" class="form-label">Status Code</label>
            <select class="form-select @error('status_code') is-invalid @enderror" id="status_code" name="status_code" required>
                <option value="301" {{ old('status_code', $oldRedirect->status_code ?? '') == 301 ? 'selected' : '' }}>301 Moved Permanently</option>
                <option value="302" {{ old('status_code', $oldRedirect->status_code ?? '') == 302 ? 'selected' : '' }}>302 Found (Temporary)</option>
            </select>
            @error('status_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Select the HTTP status code for the redirect.</div>
        </div>
        <button type="submit" class="btn btn-primary">
            {{ isset($oldRedirect) ? 'Update Redirect' : 'Create Redirect' }}
        </button>
        </form>
    </div>
</div>
@include('footer')