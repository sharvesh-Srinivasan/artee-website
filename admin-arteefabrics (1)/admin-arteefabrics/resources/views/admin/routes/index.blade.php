@include('header')

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">All Routes</h5>
        <a href="{{ route('admin.routes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Create New Route
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Name</th>
                        <th>Public URL</th>
                        <th>Component</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Sitemap</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $route)
                    <tr>
                        <td>{{ $route->display_order }}</td>
                        <td><strong>{{ $route->name }}</strong></td>
                        <td><code>{{ $route->public_url }}</code></td>
                        <td><small class="text-muted">{{ $route->component_path }}</small></td>
                        <td>
                            <span class="badge 
                                @if($route->route_type === 'static') bg-primary
                                @elseif($route->route_type === 'listing') bg-success
                                @else bg-info @endif">
                                {{ ucfirst($route->route_type) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $route->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $route->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($route->include_in_sitemap)
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <small class="text-muted">({{ $route->sitemap_priority }})</small>
                            @else
                                <i class="bi bi-dash text-muted"></i>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.routes.edit', $route->id) }}" 
                                   class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('admin.routes.redirects', $route->id) }}" 
                                   class="btn btn-outline-success" title="Redirects">
                                    <i class="bi bi-arrow-repeat"></i>
                                </a>
                                @if($route->name !== 'home')
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick="deleteRoute({{ $route->id }})" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                            </div>
                            
                            @if($route->name !== 'home')
                            <form id="delete-form-{{ $route->id }}" 
                                  action="{{ route('admin.routes.destroy', $route->id) }}" 
                                  method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-1"></i>
                            <p class="mt-3">No routes found. Create your first route!</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function deleteRoute(id) {
    if (confirm('Are you sure you want to delete this route?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@include('footer')