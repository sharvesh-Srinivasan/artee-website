<div class="btn-group" role="group">
    <a href="{{ route('admin.blog-categories.edit', $category->id) }}" class="btn btn-primary btn-sm" title="Edit">
        <i class="bi bi-pencil-square"></i>
    </a>
    <button type="button" class="btn btn-danger btn-sm delete-category" data-id="{{ $category->id }}" title="Delete">
        <i class="bi bi-trash"></i>
    </button>
</div>