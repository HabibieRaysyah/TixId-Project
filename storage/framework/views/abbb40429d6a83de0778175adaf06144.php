<?php $__env->startSection('content'); ?>
    <div class="container my-3">
        <h5 class="mb-3">Selueruh Film Sedang Tayang</h5>
        
        <form action="" method="GET">
            <div class="row">
                <div class="col-10">
                    <input type="text" class="form-control" placeholder="Cari judul film.." name="search_movie">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>

        <div class="d-flex justify-content-center flex-wrap gap-2 my-3 ">
            <?php $__currentLoopData = $movies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $movie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card" style="width: 15rem; margin: 5px;">
                    <img src="<?php echo e(asset('storage/' . $movie->poster)); ?>" alt="Sunset Over the Sea" class="card-img-top">
                    <div class="card-body" style="padding: 0 !important">
                        <p class="card-text text-center bg-primary py-2"><a
                                href="<?php echo e(route('schedules.detail', $movie->id)); ?>" class="text-warning"
                                style="text-decoration: none;"><b>Beli Tiket</b></a></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\movies.blade.php ENDPATH**/ ?>