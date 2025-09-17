<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4>Dashboard</h4>
    <hr>
    <div class="d-md-flex gap-3">
        <div class="card bg bg-danger" style="width: 300px">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-brands fa-steam" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1><?php echo e($product->count()); ?></h1>
                    <h6>Data Product</h6>
                </div>
            </div>
        </div>
    <div class="d-md-flex gap-3">
        <div class="card bg bg-warning" style="width: 300px">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-brands fa-discord" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1><?php echo e($member->count()); ?></h1>
                    <h6>Data Member</h6>
                </div>
            </div>
        </div>
    <div class="d-md-flex gap-3">
        <div class="card bg bg-primary" style="width: 300px">
            <div class="card-body d-flex align-items-center justify-content-between text-white">
                <i class="fa-brands fa-windows" style="font-size: 50px"></i>
                <div class="item-count text-end">
                    <h1><?php echo e($category->count()); ?></h1>
                    <h6>Data Category</h6>
                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/dashboard.blade.php ENDPATH**/ ?>