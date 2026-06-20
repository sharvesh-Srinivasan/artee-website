<a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning me-1">Edit</a>
<form action="{{ route('users.block-toggle', $user) }}" method="POST" style="display:inline-block;">
    @csrf
    <button class="btn btn-sm {{ $user->is_blocked ? 'btn-success' : 'btn-secondary' }} me-1" onclick="return confirm('{{ $user->is_blocked ? 'Unblock' : 'Block' }} this user?')">{{ $user->is_blocked ? 'Unblock' : 'Block' }}</button>
</form>
<form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline-block;">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
</form> 