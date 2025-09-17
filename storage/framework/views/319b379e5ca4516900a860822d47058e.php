<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h2 class="mb-4">Cart</h2>
    <hr>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $total = 0;
                ?>
                <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="<?php echo e(asset('storage/image/'. $item->product->image)); ?>" alt="Product" width="100px" height="100px" class="me-3">
                            <div>
                                <h6 class="mb-0"><?php echo e($item->product->name); ?></h6>
                                <small><?php echo e($item->product->description); ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?php echo e($item->product->price); ?></td>
                    <td>
                        <input type="number" class="form-control" value="<?php echo e($item->qty); ?>" min="1" style="width: 80px">
                    </td>
                    <td><?php echo e($item->qty * $item->product->price); ?></td>
                    <td>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>
                <?php
                    $total=$total +($item->qty * $item->product->price);
                ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="/home" class="btn btn-outline-secondary">Lanjut Belanja</a>
        <div>
            <h5>Total: <strong><?php echo e($total); ?></strong></h5>
            <a href="/checkout" class="btn btn-primary">Checkout</a>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/cart.blade.php ENDPATH**/ ?>