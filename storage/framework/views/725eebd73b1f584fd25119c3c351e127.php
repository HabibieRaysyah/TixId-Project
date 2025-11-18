<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <?php if(Session::get('failed')): ?>
        <div class="alert alert-danger"><?php echo e(Session::get('failed')); ?></div>
        <?php endif; ?>
        <?php $__currentLoopData = $cinemas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $cinema): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('cinemas.schedules', $cinema->id)); ?>" class="card my-1">
                <div class="card-body d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <h5 class="fa-solid fa-star text-secondary me-2"></h5>
                        <h5 ><?php echo e($cinema->name); ?></h5>
                    </div>
                    <div>
                        <h5 class="fa-solid fa-arrow-right text-secondary"></h5>
                    </div>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views/schedule/cinemas.blade.php ENDPATH**/ ?>