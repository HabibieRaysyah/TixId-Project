<?php $__env->startSection('content'); ?>
    <div class="container mt-5">
        <?php if(Session::get('failed')): ?>
            <div class="alert alert-danger"><?php echo e(Session::get('failed')); ?></div>
        <?php endif; ?>
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <div class="d-flex">
            <a href="<?php echo e(Route('staff.promos.index')); ?>" class="btn btn-link">Kembali</a>
        </div>
        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Kode</th>
                    <th>Total Potongan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php $__empty_1 = true; $__currentLoopData = $promos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($key + 1); ?></td>
                        <td><?php echo e($promo['promo_code']); ?></td>
                        <td>
                            <?php if($promo->type == 'rupiah'): ?>
                                Rp.
                            <?php endif; ?>
                            <?php echo e(number_format($promo['discount'], 0, ',', '.')); ?>

                            <?php if($promo->type == 'percent'): ?>
                                %
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($promo->actived == 1): ?>
                                <div class="badge badge-success">Aktif</div>
                            <?php else: ?>
                                <div class="badge badge-danger">Non-Aktif</div>
                            <?php endif; ?>
                        </td>
                        <td class="d-flex justify-content-center">

                            <form action="<?php echo e(Route('staff.promos.restore', $promo->id)); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn btn-primary">Restore</button>
                            </form>
                            <form action="<?php echo e(Route('staff.promos.deletepermanent', $promo->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" href="" class="btn btn-danger ms-2">Delete Permanent</button>
                            </form>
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

                </table>
            </div>
        </div>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\staff\promos\recylebin.blade.php ENDPATH**/ ?>