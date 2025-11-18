<?php $__env->startSection('content'); ?>
    <div class="container pt-5">
        <div class="d-flex justify-content-center">
            <?php if(Session::get('success')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('success')); ?></div>
            <?php endif; ?>
            <div>
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <i class="fa-solid fa-location-dot me-3"></i><?php echo $schedules[0]['cinema']['location'] ?? '<h1>Tidak ada Film </h1>'; ?>

                        </div>
                        <hr>
                        <?php $__currentLoopData = $schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="my-2">
                                <div class="d-flex">
                                    <div style="width: 150px; height: 200px;">
                                        <img src="<?php echo e(asset('storage/' . $schedule->movie->poster)); ?>" alt=""
                                            class="w-100">
                                    </div>
                                    <div class="ms-5 mt-4 ">
                                        <h5><?php echo e($schedule->movie->title); ?></h5>
                                        <table>
                                            <tr>
                                                <td><b class="text-secondary">Genre</b></td>
                                                <td class="px-3"></td>
                                                <td><?php echo e($schedule->movie->genre); ?></td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Durasi</b></td>
                                                <td class="px-3"></td>
                                                <td><?php echo e($schedule->movie->duration); ?></td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Sutradara</b></td>
                                                <td class="px-3"></td>
                                                <td><?php echo e($schedule->movie->director); ?></td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Rating Usia</b></td>
                                                <td class="px-3"></td>
                                                <td><span class="badge bg-danger"><?php echo e($schedule->movie->age_rating); ?></span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Description</b></td>
                                                <td class="px-3"></td>
                                                <td style="max-width: 500px;">
                                                    <?php echo e(Str::limit($schedule->movie->description, 250, '...')); ?>

                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="w-100 my-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <b>Rp. <?php echo e(number_format($schedule->price, 0, ',', '.')); ?></b>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="d-flex gap-3 ps-3 my-2">
                                        <?php $__currentLoopData = $schedule->hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hours): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            
                                            <div class="btn btn-outline-secondary" style="cursor: pointer"
                                                onclick="selectedHour('<?php echo e($schedule->id); ?>','<?php echo e($index); ?>', this)">
                                                <?php echo e($hours); ?>

                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>

                            </div>
                            <hr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="w-100 p-2 bg-light text-center fixed-bottom " id="wrapBtn">
                        
                        <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI
                            TIKET</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        // menyimpan element sebelumnya yg pernah di klik
        let elementBefore = null;

        function selectedHour(scheduleId, hourId, el) {
            // jika element sebelumnya ada ,dan skeranga pindah ke element lain kliknya , ubah element sblmnya jd putih lg

            if (elementBefore) {
                // ubah styling css: style.porterty
                elementBefore.style.background = "";
                elementBefore.style.color = "";
                // property css kebab ( border-color) di js jadi camel(boderColor)
                elementBefore.style.borderColor = "";
            }
            el.style.background = '#112646';
            el.style.color = "white";
            el.style.borderColor = '#112646';
            // update elemetn sebelumnya pake element baru
            elementBefore = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTicket = document.querySelector("#btnTicket");
            // kasi warna biru ke div wrap dan hilangkan wran abu
            // warna abu dari 'bg-light' class boostrap
            wrapBtn.classList.remove('bg-light');
            wrapBtn.style.background = "#112646";
            //siapakn route

            let url = "<?php echo e(route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId'])); ?>"
                .replace(':scheduleId', scheduleId) // ubah parameter (:) dengan value dari js
                .replace(':hourId', hourId);
            // isi url ke href btnTicket
            btnTicket.href = url;
            btnTicket.style.color = 'white';

        }


    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\cinemas-schedules.blade.php ENDPATH**/ ?>