<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4>Data Member</h4>
    <a href="/admin/member/create" class="btn btn-primary">New product</a>
    <hr>
    <?php if(Session::get('success') !== null): ?>
    <div class="alert alert-success">
        <strong>Success</strong> <?php echo e(Session::get('success')); ?>

    </div>
    <?php endif; ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <td>NO</td>
                <td>Name Member</td>
                
                <td>Number_phone</td>
                <td>Address</td>
                <td>Level</td>
                
                <td>User</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $member; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($item->name); ?></td>
                
                <td><?php echo e($item->number_phone); ?></td>
                <td><?php echo e($item->address); ?></td>
                <td><?php echo e($item->user->level); ?></td>
                <td>
                    <img src="<?php echo e(asset('storage/member/'. $item->image)); ?>" alt="" width="100" height="100">
                </td>
                <td><?php echo e($item->user->id); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.edit-member', Crypt::encrypt($item->id))); ?>" class="btn btn-info" >Edit</a>
                    <a href="<?php echo e(route('admin.delete-member', Crypt::encrypt($item->id))); ?>" class="btn btn-danger" onclick="return confirm('Delete This Data?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('Admin.template', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\hikmat\test\laravel\skillhikmat\resources\views/Admin/member.blade.php ENDPATH**/ ?>