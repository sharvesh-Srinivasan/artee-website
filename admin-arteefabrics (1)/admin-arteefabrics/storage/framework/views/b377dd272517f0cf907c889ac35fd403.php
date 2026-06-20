<div class="btn-group">
<a href="<?php echo e(route('categories.edit', $category->id)); ?>" class="btn btn-sm btn-primary">Edit</a>
<form action="<?php echo e(route('categories.destroy', $category->id)); ?>" method="POST" style="display:inline;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
</form>
</div><?php /**PATH /var/www/html/admin/admin-arteefabrics/resources/views/admin/categories/partials/actions.blade.php ENDPATH**/ ?>