<?php $__env->startSection('content'); ?>
<style>
    a{
        text-decoration: none;
        color: black;
    }
</style>
    <div class="container">
        <div class="mt-4 p-5 text-white rounded bg-shop-secondary">
            <h1 class="text-shop-main">Welcome <?php echo e($user); ?></h1>
            <p>The BELI.CO shop is a shop that provides various quality electronic products at competitive prices. Here, customers can find a variety of the latest electronic goods, from smartphones, laptops, televisions, audio devices, to smart household equipment. The BELI.CO store is here to provide a comfortable and easy shopping experience, with a wide selection of products from well-known brands that can meet everyday technology needs.

                With friendly and professional service.</p>
        </div>
        <div class="mt-4">
            <h3>Best Seller</h3>
            <ul class="nav nav-pills d-flex justify-content-center pb-5">
                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key =>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e($key==0?'active':''); ?>" data-bs-toggle="pill" href="#product<?php echo e($item->id); ?>" ><?php echo e($item->name); ?></a>
                </li>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
            <div class="tab-content">
                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item_category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="tab-pane container  <?php echo e($key==0?'active':''); ?>" id="product<?php echo e($item_category->id); ?>">
                    <div class="d-flex gap-2">
                        <?php $__currentLoopData = $item_category->product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('product.detail',Crypt::encrypt($item->id))); ?>">
                            
                            <div class="card" style="width:400px">
                                <img class="card-img-top" style="height: 300px" src="<?php echo e(asset('storage/image/'. $item->image)); ?>" alt="Card image">
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo e($item->name); ?></h4>
                                    <p class="card-text"><?php echo e($item->description); ?></p>
                                    <label for="" class="bg bg-success p-1 text-white rounded">Rp. <?php echo e(number_format($item->price,0,",",".")); ?></label>
                                    <a href="/cart/<?php echo e(Crypt::encrypt($item->id)); ?>" class="btn btn-primary">BUY</a>
                                </div>
                            </div>
                            
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\oz\test\laravel\OnlineShop\resources\views/home.blade.php ENDPATH**/ ?>