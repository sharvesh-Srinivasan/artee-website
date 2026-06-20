@include('header')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Pages</h2>
        <a href="{{ route('page-builder.create') }}" target="_blank" class="btn btn-primary">Add New</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width:5%;">ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th style="width:20%;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
                <tr>
                    <td>{{ $page->id }}</td>
                    <td>{{ $page->title }}</td>
                    <td>{{ $page->slug }}</td>
                    <td>
                        <a href="{{ route('page-builder.edit', $page->id) }}" target="_blank" class="btn btn-sm btn-secondary">Edit</a>

                        <form action="{{ route('page-builder.delete', $page->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this page?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No pages found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex">
        {{ $pages->links() }}
    </div>
</div>

@include('footer')