<?php $__env->startSection('content'); ?>
<div class="container pt-4">
    <h1>DESCRIPTION PRODUCT</h1>
    <div class="row d-flex justify-content-center pt-3">
        <div class="col-3">
            <img src="<?php echo e(asset('storage/image/'.$product->image)); ?>" alt="" style="width: 100%; height:300px">
            <div class="row">
                
            </div>
        </div>
        <div class="col-9">
                <h4><?php echo e($product->name); ?></h4>
                <hr>
                <h3>Rp<?php echo e($product->price); ?></h3>
                <hr>
                <p>
                    <b>Category: <?php echo e($product->category->name); ?></b><br>
                    <?php echo e($product->description); ?>

                </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/desk.blade.php ENDPATH**/ ?>