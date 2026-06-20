<div class="btn-group">
<a href="<?php echo e(route('categories.edit', $category->id)); ?>" class="btn btn-sm btn-primary">Edit</a>
<form action="<?php echo e(route('categories.destroy', $category->id)); ?>" method="POST" style="display:inline;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
</form>
</div><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/categories/partials/actions.blade.php ENDPATH**/ ?>