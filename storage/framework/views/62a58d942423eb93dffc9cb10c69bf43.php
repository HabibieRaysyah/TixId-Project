<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success">
                <?php echo e(Session::get('success')); ?>

            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(Route('admin.movies.index')); ?>" class="btn btn-link">Kembali</a>
        </div>
        <h5 class="mt-3">Data Film</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $__empty_1 = true; $__currentLoopData = $movies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $movie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($key + 1); ?></td>
                    <td><img src="<?php echo e(asset('storage/' . $movie->poster)); ?>" alt="" style="width:auto; height: 100px;">
                    </td>
                    <td><?php echo e($movie->title); ?></td>
                    <td>
                        <?php if($movie->actived == 1): ?>
                            <div class="badge badge-success">Actived</div>
                        <?php else: ?>
                            <div class="badge badge-danger">No-Actived</div>
                        <?php endif; ?>
                    </td>
                    <td class="d-flex ">
                        <a href="<?php echo e(Route('admin.movies.restore', $movie->id)); ?>" class="btn btn-primary">Restore</a>
                        <a href="<?php echo e(Route('admin.movies.deletepermanent', $movie->id)); ?>"
                            class="btn btn-danger ms-3">DeletePermanent</a>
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
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\admin\movie\recylebin.blade.php ENDPATH**/ ?>