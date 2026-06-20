<div class="btn-group">
    <a href="{{ route('admin.blog-posts.edit', $post->id) }}" class="btn btn-sm btn-primary">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
    <form action="{{ route('admin.blog-posts.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this blog post?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            <i class="bi bi-trash me-1"></i>Delete
        </button>
    </form>
</div>