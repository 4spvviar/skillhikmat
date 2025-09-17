<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4>Edit Product</h4>
    <?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <strong>Validate Invalid</strong>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <ul>
            <li><?php echo e($item); ?></li>
        </ul>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>
    <hr>
    <form action="<?php echo e(route('admin.update-category', Crypt::encrypt($category->id))); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" value="<?php echo e($category->name); ?>" class="form-control">
        </div>

        <div class="mb-3 mt-3">
            <input type="submit" value="UPDATE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\OnlineShop\resources\views/Admin/edit-category.blade.php ENDPATH**/ ?>