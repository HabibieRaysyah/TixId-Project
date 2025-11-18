<?php $__env->startSection('content'); ?>
    <div class="container mt-5">
        <?php if(Session::get('error')): ?>
            <div class="alert alert-danger"><?php echo e(Session::get('failed')); ?></div>
        <?php endif; ?>
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-between">
            <div class="justify-content-start">
                <h3 class="">Jadwal Tayang</h3>
            </div>
            <div class="justify-content-end">
                <a href="<?php echo e(Route('staff.schedules.index')); ?>" class="ms-3 btn btn-link">Kembali</a>
            </div>
        </div>



        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>

                <?php $__empty_1 = true; $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($key + 1); ?></td>
                        <td><?php echo e($schedule->cinema->name); ?></td>
                        <td><?php echo e($schedule->movie ? $schedule->movie->title : '-'); ?></td>
                        <td>Rp. <?php echo e(number_format($schedule->price, 0, '.', ',')); ?></td>
                        <td>
                            <ul>
                                <?php $__currentLoopData = $schedule->hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hours): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($hours); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>           
                            </ul>
                        </td>
                        <td class="d-flex justify-content-center">
                            <form action="<?php echo e(Route('staff.schedules.restore', $schedule->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn btn-primary ms-2">Restore</button>
                            </form>

                            <form action="<?php echo e(Route('staff.schedules.deletepermanent', $schedule->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger ms-2">Delete</button>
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

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\staff\schedule\recylebin.blade.php ENDPATH**/ ?>