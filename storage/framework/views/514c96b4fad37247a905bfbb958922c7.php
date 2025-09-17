<?php $__env->startSection('content'); ?>
<div class="container pt-4">
    <h1>DESCRIPTION PRODUCT</h1>
    <div class="row d-flex justify-content-center pt-3">
        <div class="col-3">
            <img src="<?php echo e(asset('assets/image/'.$product->image)); ?>" alt="" style="width: 100%; height:300px">
            <div class="row">
                <div class="col-3 d-flex gap-2">
                    <img src="<?php echo e(asset('assets/image/IMG_1613.webp')); ?>" alt="" style="width: 120%">
                    <img src="<?php echo e(asset('assets/image/IMG_1671_0a598c1f-64f6-4b72-98c7-32983dee88e9.webp')); ?>" alt="", style="width: 120%">
                    <img src="<?php echo e(asset('assets/image/IMG_1623.webp')); ?>" alt="" style="width: 120%">
                    <img src="<?php echo e(asset('assets/image/IMG_1623.webp')); ?>" alt="" style="width: 120%">
                </div>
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

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\OnlineShop\resources\views/desk.blade.php ENDPATH**/ ?>