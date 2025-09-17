<?php $__env->startSection('content'); ?>
    <div class="container d-flex justify-content-center mt-5">
        <form action="/payment/<?php echo e(Crypt::encrypt($invoice->no_invoice)); ?>" method="post" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card shadow-sm p-4" style="max-width: 500px; width: 200%;">
                <h5 class="mb-1">Confirm Payment</h5>
                <p class="text-muted mb-3">Quickly and secure, free transactions.</p>

                <div class="bg-light p-3 rounded mb-3">
                    <p class="fw-semibold mb-3">Details</p>
                    <div class="d-flex flex-column">
                        <span>Date Invoice: <?php echo e(date('d-m-Y', strtotime($invoice->created_at))); ?></span>
                        <span>Expired Date Invoice: <?php echo e(date('d-m-Y', strtotime($invoice->updated_at))); ?></span>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4 fw-semibold">items</div>
                        <div class="col-md-2 fw-semibold">Qty</div>
                        <div class="col-md-3 fw-semibold">Price</div>
                        <div class="col-md-3 fw-semibold">Sub Total</div>
                    </div>
                    <?php
                        $total = 0;
                    ?>
                    <?php $__currentLoopData = $invoice->invoicedetail; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="row">
                         <div class="col-md-4 fw-semibold"><?php echo e($item->product->name); ?></div>
                        <div class="col-md-2 fw-semibold"><?php echo e($item->qty); ?></div>
                        <div class="col-md-3 fw-semibold"><?php echo e($item->price); ?></div>
                        <div class="col-md-3 fw-semibold"><?php echo e($item->qty * $item->price); ?></div>
                    </div>
                    <?php
                        $total = $total + $item->qty * $item->price;
                    ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <hr>
                    <div class="d-flex justify-content-between fw-semibold">
                        <span>Total amount</span>
                        <span>Rp. <?php echo e($total); ?></span>
                    </div>
                </div>

                <span class="mb-1">Upload Proof Payment</span>
                <input type="file" name="proof" id="proof" class="form-control">

                <div class="d-flex gap-2 mt-5">
                    <button class="btn btn-outline-secondary w-50">Cancel Payment</button>
                    <button type="submit" class="btn w-50 text-white" style="background-color: #7b6ef6">Confirm Payment</button>
                </div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/invoice.blade.php ENDPATH**/ ?>