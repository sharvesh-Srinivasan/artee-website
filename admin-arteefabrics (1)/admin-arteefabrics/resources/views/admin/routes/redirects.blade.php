@include('header')
<div class="mb-3">
    <a href="{{ route('admin.routes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to Routes
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">URL Change History</h5>
        <p class="text-muted small mb-0">
            All previous URLs for "<strong>{{ $route->name }}</strong>" automatically redirect to: 
            <code>{{ $route->public_url }}</code>
        </p>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Old URL</th>
                        <th>New URL</th>
                        <th>Status Code</th>
                        <th>Hit Count</th>
                        <th>Last Hit</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redirects as $redirect)
                    <tr>
                        <td><code>{{ $redirect->old_url }}</code></td>
                        <td><code class="text-primary">{{ $redirect->new_url }}</code></td>
                        <td>
                            <span class="badge {{ $redirect->status_code == 301 ? 'bg-success' : 'bg-warning' }}">
                                {{ $redirect->status_code }}
                            </span>
                        </td>
                        <td>{{ number_format($redirect->hit_count) }}</td>
                        <td>
                            <small class="text-muted">
                                {{ $redirect->last_hit_at ? $redirect->last_hit_at->diffForHumans() : 'Never' }}
                            </small>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $redirect->created_at->format('M d, Y') }}
                            </small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-info-circle display-1 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">No redirects yet</p>
                            <small class="text-muted">When you change the URL, a redirect will be created automatically</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($redirects->count() > 0)
<div class="alert alert-info mt-3" role="alert">
    <div class="d-flex">
        <i class="bi bi-shield-check fs-4 me-3"></i>
        <div>
            <h6 class="alert-heading">SEO Protection Active</h6>
            <p class="mb-0 small">
                All old URLs automatically redirect with 301 (permanent) status, preserving SEO rankings and preventing broken links.
            </p>
        </div>
    </div>
</div>
@endif
@include('footer')