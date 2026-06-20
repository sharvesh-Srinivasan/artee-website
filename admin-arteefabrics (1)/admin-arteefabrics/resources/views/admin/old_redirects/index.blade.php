@include('header')

<div class="mb-3">
    <a href="{{ route('admin.old-redirects.create') }}" class="btn flex float-end mt-4 btn-outline-primary btn-sm">
        <i class="bi bi-plus me-1"></i> Create old Routes
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Old Redirects</h5>
        <p class="text-muted small mb-0">
            Manage old URL redirects for your site.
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
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($oldRedirects as $redirect)
                    <tr>
                        <td><code>{{ $redirect->old_url }}</code></td>
                        <td><code class="text-primary">{{ $redirect->new_url }}</code></td>
                        <td>
                            <span class="badge {{ $redirect->status_code == 301 ? 'bg-success' : 'bg-warning' }}">
                                {{ $redirect->status_code }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $redirect->created_at->format('M d, Y') }}
                            </small>
                        </td>
                        <td>
                            <a href="{{ route('admin.old-redirects.edit', $redirect->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.old-redirects.destroy', $redirect->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this redirect?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-info-circle display-1 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">No old redirects found</p>
                            <small class="text-muted">You can create old redirects.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $oldRedirects->links() }}
    </div>
</div>
@include('footer')