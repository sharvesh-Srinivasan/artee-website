<a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-warning me-1">Edit</a>
<form action="<?php echo e(route('users.block-toggle', $user)); ?>" method="POST" style="display:inline-block;">
    <?php echo csrf_field(); ?>
    <button class="btn btn-sm <?php echo e($user->is_blocked ? 'btn-success' : 'btn-secondary'); ?> me-1" onclick="return confirm('<?php echo e($user->is_blocked ? 'Unblock' : 'Block'); ?> this user?')"><?php echo e($user->is_blocked ? 'Unblock' : 'Block'); ?></button>
</form>
<form action="<?php echo e(route('users.destroy', $user)); ?>" method="POST" style="display:inline-block;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</button>
</form> <?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/users/partials/actions.blade.php ENDPATH**/ ?>