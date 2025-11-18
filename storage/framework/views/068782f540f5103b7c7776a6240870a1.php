<?php $__env->startSection('content'); ?>
    <div class="container mt-5">
        <?php if(Session::get('failed')): ?>
            <div class="alert alert-danger"><?php echo e(Session::get('failed')); ?></div>
        <?php endif; ?>
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <div class="d-flex">
            <a href="<?php echo e(Route('admin.staff.index')); ?>" class="btn btn-link">Kembali</a>
        </div>
        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Nama Staff</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>

                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($key + 1); ?></td>
                    <td><?php echo e($user->name); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td>
                        <p class="badge badge-success"><?php echo e($user->role); ?></p>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="<?php echo e(Route('admin.staff.restore', $user->id)); ?>" class="btn btn-primary">Restore</a>
                        <a href="<?php echo e(Route('admin.staff.deletepermanent', $user->id)); ?>" class="btn btn-danger ms-3">Delete
                            Permanent</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="10" class="text-center py-5 text-secondary">
                        <h1>Data Tidak Ada</h1>
                        <i class="fa-solid fa-trash" style="font-size: 100px"></i>
                    </td>
                </tr>
                <?php endif; ?>
                </tr>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\admin\staff\recylebin.blade.php ENDPATH**/ ?>