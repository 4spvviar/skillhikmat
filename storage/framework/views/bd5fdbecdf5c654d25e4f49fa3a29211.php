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
                    <th>Bukti</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $invoice; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <form action="<?php echo e(route('admin.invoice.update', Crypt::encrypt($item->no_invoice))); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <tr>
                        <td><?php echo e($item->no_invoice); ?></td>
                        <td><?php echo e($item->created_at); ?></td>
                        <td><?php echo e($item->expired_date); ?></td>
                        <td><select name="status" id="status">
                            <option value="0" <?php echo e($item->status == 0? 'selected' : ''); ?>>No Paid</option>
                            <option value="1" <?php echo e($item->status == 1? 'selected' : ''); ?>>Paid</option>
                        </select>
                    </td>
                    <td>
                        <img src="<?php echo e(asset('storage/invoice/'.$item->proof)); ?>"
                        style="width: 100px;height: 100p" class="me-3" alt="product">
                    </td>
                        <td>
                            <input type="submit" value="Change Status" name="change" class="btn btn-sm btn-warning">
                        </td>
                    </tr>
                </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/invoice.blade.php ENDPATH**/ ?>