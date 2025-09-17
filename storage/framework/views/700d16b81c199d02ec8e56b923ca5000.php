<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h2 class="mb-4">Invoice</h2>
    <hr>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No invoice</th>
                    <th>Date</th>
                    <th>Due Date</th>
                    <th>Status Invoice</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $invoice; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($item->no_invoice); ?></td>
                        <td><?php echo e($item->created_at); ?></td>
                        <td><?php echo e($item->expired_date); ?></td>
                        <td>
                           <?php if($item->proof == '-'): ?>
                            <?php echo e('No Paid'); ?>

                            <?php else: ?>
                            <?php if($item->status == 0): ?>
                                <?php echo e('Wait for Confirmation'); ?>

                                <?php else: ?>
                                <?php echo e('Paid'); ?>

                            <?php endif; ?>
                           <?php endif; ?>
                    </td>
                    <td>
                        <img src="<?php echo e(('storage/invoice/ ' . $item->proof)); ?>"
                        style="width: 100px;height: 100p" class="me-3" alt="product">
                    </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/data.blade.php ENDPATH**/ ?>