<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4>Add Member</h4>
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
    <form action="<?php echo e(route('admin.store-post')); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="number_phone" class="form-label">Number</label>
            <input type="number" name="number_phone" id="number_phone" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="address" class="form-label">Address</label>
            <textarea type="text" name="address" id="address" class="form-control"></textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>
        
        

        <div class="mb-3 mt-3">
            <input type="submit" value="SAVE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/create-member.blade.php ENDPATH**/ ?>