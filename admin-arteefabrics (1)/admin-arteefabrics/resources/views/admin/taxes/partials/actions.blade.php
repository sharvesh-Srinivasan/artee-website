<a href="{{ route('taxes.edit', $tax) }}" class="btn btn-sm btn-warning">Edit</a>
<form action="{{ route('taxes.destroy', $tax) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this tax?')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-danger">Delete</button>
</form> 