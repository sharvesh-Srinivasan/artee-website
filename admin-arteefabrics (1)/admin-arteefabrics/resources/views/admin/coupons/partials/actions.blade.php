<a href="{{ route('coupons.edit', $coupon->id) }}" class="btn btn-sm btn-warning me-1"><i class="bi bi-pencil"></i> Edit</a>
<form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
        <i class="bi bi-trash"></i> Delete
    </button>
</form> 