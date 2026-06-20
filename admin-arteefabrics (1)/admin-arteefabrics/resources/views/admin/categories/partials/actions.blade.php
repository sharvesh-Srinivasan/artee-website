<div class="btn-group">
<a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a>
<form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
</form>
</div>