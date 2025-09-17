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
    <form action="<?php echo e(route('admin.update-member', Crypt::encrypt($member->id))); ?>" method="post" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3 mt3">
            <label for="name" class="form-label">Name </label>
            <input type="text" name="name" id="name" value="<?php echo e($member->name); ?>" class="form-control">
        </div>
        <div class="mb-3 mt3">
            <label for="email" class="form-label"> Email</label>
            <input type="email" name="email" id="email" class="form-control" min="0">
        </div>
        <div class="mb-3 mt3">
            <label for="number_phone" class="form-label">Number</label>
            <textarea type="number" name="number_phone" id="number_phone" class="form-control"><?php echo e($member->number_phone); ?></textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="address" class="form-label">Address</label>
            <textarea type="text" name="address" id="address" class="form-control"><?php echo e($member->address); ?></textarea>
        </div>
        <div class="mb-3 mt3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" min="0">
        </div>

        <div class="mb-3 mt3">
            <label for="foto" class="form-label">Foto</label><br>
            <img src="<?php echo e(asset('storage/member/'.$member->foto)); ?>" alt="" style="width: 100px; height:150px">
            <input type="file" name="foto" id="foto" class="form-control mt-3">
        </div>

        <div class="mb-3 mt-3">
            <input type="submit" value="UPDATE" class="btn btn-primary w-100">
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/edit-member.blade.php ENDPATH**/ ?>