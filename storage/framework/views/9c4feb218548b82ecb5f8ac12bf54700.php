<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4>Add Product</h4>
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
    <form action="<?php echo e(route('admin.store')); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name Product</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="price" class="form-label">Price Product</label>
            <input type="number" name="price" id="price" class="form-control" min="0">
        </div>
        <div class="mb-3 mt3">
            <label for="description" class="form-label">Description Product</label>
            <textarea type="text" name="description" id="description" class="form-control"></textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="image" class="form-label">Image Product</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="categories_id" class="form-label">Category product</label>
            <select name="categories_id" id="categories_id" class="form-select">
                 <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/create.blade.php ENDPATH**/ ?>