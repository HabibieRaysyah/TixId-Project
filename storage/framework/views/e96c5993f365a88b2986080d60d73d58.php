<?php $__env->startSection('content'); ?>
    <div class="container card my-5 p-4">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                        type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Tiket
                        Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                        type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Tiket Tidak
                        Aktif</button>
                </li>

            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                    tabindex="0">
                    <h5 class="my-4">Data Tiket AKtif , <?php echo e(Auth::user()->name); ?></h5>
                    <?php $__currentLoopData = $ticketActive; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card w-25">
                            <div class="card-body">
                                <h5><?php echo e($ta->schedule->cinema->name); ?></h5>
                                <hr>
                                <h3 class="text-success">TICKET ACTIVE</h3>
                                <p>Movie : <b><?php echo e($ta->schedule->movie->title); ?></b>
                                </p>
                                <p>Tanggal :
                                    <b><?php echo e(\Carbon\Carbon::parse($ta->ticketPayment->booked_date)->format('d F , Y')); ?></b>
                                </p>
                                <p>Waktu : <b><?php echo e(\Carbon\Carbon::parse($ta->hour)->format('H:i')); ?></b></p>
                                <p>Kursi : <b>
                                        <?php $__currentLoopData = $ta->rows_of_seats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kursi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo e($kursi . ' '); ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </b></p>
                                <p>Harga Tiket : <b> Rp. <?php echo e(number_format($ta->schedule->price, 0, ',', '.')); ?></b></p>
                                <a href="<?php echo e(route('tickets.export.pdf', $ta->id)); ?>" class="btn btn-link">Download
                                    (.pdf)</a>
                            </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                <h5 class="my-4">Data Tiket Kadaluarsa , <?php echo e(Auth::user()->name); ?></h5>
                <div class="d-flex">
                    <?php $__currentLoopData = $ticketNonActive; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tna): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="ms-3 card w-25">
                            <div class="card-body">
                                <h5><?php echo e($tna->schedule->cinema->name); ?></h5>
                                <hr>
                                <h3 class="text-danger">TICKET NON ACTIVE</h3>
                                <p>Movie : <b><?php echo e($tna->schedule->movie->title); ?></b>
                                </p>
                                <p>Tnanggal :
                                    <b><?php echo e(\Carbon\Carbon::parse($tna->ticketPayment->booked_date)->format('d F , Y')); ?></b>
                                </p>
                                <p>Waktu : <b><?php echo e(\Carbon\Carbon::parse($tna->hour)->format('H:i')); ?></b></p>
                                <p>Kursi : <b>
                                        <?php $__currentLoopData = $tna->rows_of_seats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kursi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo e($kursi . ' '); ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </b></p>
                                <p>Harga Tiket : <b> Rp. <?php echo e(number_format($tna->schedule->price, 0, ',', '.')); ?></b></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views/ticket/index.blade.php ENDPATH**/ ?>