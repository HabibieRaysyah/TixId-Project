<?php $__env->startSection('content'); ?>
    <div class="container pt-5">
        <div class="d-flex justify-content-center">
            <div>
                <div class="w-75 d-block m-auto">
                    <div style="width: 150px; height: 200px;">
                        <img src="<?php echo e(asset('storage/' . $movie->poster)); ?>" alt="" class="w-100">
                    </div>
                </div>
            </div>

            <div class="ms-5 mt-4 ">
                <h5><?php echo e($movie->title); ?></h5>
                <table>
                    <tr>
                        <td><b class="text-secondary">Genre</b></td>
                        <td class="px-3"></td>
                        <td><?php echo e($movie->genre); ?></td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Durasi</b></td>
                        <td class="px-3"></td>
                        <td><?php echo e($movie->duration); ?></td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Sutradara</b></td>
                        <td class="px-3"></td>
                        <td><?php echo e($movie->director); ?></td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Rating Usia</b></td>
                        <td class="px-3"></td>
                        <td><span class="badge b

                        g-danger"><?php echo e($movie->age_rating); ?></span></td>
                    </tr>
                    <tr>
                        <td><b class="text-secondary">Description</b></td>
                        <td class="px-3"></td>
                        <td style="max-width: 500px;"><?php echo e(Str::limit($movie->description, 250, '...')); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="w-100 row mt-5">
            <div class="col-6 pe-5">
                <div class="d-flex flex-column justify-content-end align-items-end">
                    <div class="d-flex align-items-center">
                        <h3 class="text-warning me-1">9.2</h3>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                        <i class="fa fa-star text-warning"></i>
                    </div>
                    <small>4.414 Vote</small>
                </div>
            </div>
            <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                <div class="d-flex align-items-center">
                    <div class="fa fa-heart text-danger me-2"></div>
                    <b>Masukan Watchlist</b>
                </div>
                <small>9.000 Orang</small>
            </div>
            <div class="d-flex w-100 bg-light mt-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Bioskop
                    </button>
                    <ul class="dropdown-menu w-100">
                        <?php $__currentLoopData = $listCinema->schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a class="dropdown-item " href="?search-cinema=<?php echo e($schedule->cinema->id); ?>"><?php echo e($schedule->cinema->name); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Sortir
                    </button>
                    <?php
                        // ambil nilai tanda tanya ? di url : request()->get('nama-params')
                        if (request()->get('sort-price')) {
                            // Kalau di url ada ?sort-price=
                            // cek jika nilai di url skrng ASC, maka berikutnya jd DESC
                            if (request()->get('sort-price') == 'ASC') {
                                $typePrice = 'DESC';
                            } else {
                                $typePrice = 'ASC';
                            }
                            // kalau di url gaada ?sort-price = berarti baru pertama kalai klik sortir isi default menjadi ASC
                        } else {
                            $typePrice = 'ASC';
                        }
                        // ambil nilai tanda tanya ? di url : request()->get('nama-params')
                        if (request()->get('sort-alfabet')) {
                            // Kalau di url ada ?sort-price=
                            // cek jika nilai di url skrng ASC, maka berikutnya jd DESC
                            if (request()->get('sort-alfabet') == 'ASC') {
                                $typeAlfabet = 'DESC';
                            } else {
                                $typeAlfabet = 'ASC';
                            }
                            // kalau di url gaada ?sort-price = berarti baru pertama kalai klik sortir isi default menjadi ASC
                        } else {
                            $typeAlfabet = 'ASC';
                        }
                    ?>
                    <ul class="dropdown-menu w-100">
                        
                        <li><a class="dropdown-item " href="?sort-price=<?php echo e($typePrice); ?>">Harga</a></li>
                        <li><a class="dropdown-item " href="?sort-alfabet=<?php echo e($typeAlfabet); ?>">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                <?php $__currentLoopData = $movie->schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <i class="fa-solid fa-building"></i><b class="ms-2"><?php echo e($schedule->cinema->name); ?></b>
                            </div>
                            <div>
                                <b>Rp. <?php echo e(number_format($schedule->price, 0, ',', '.')); ?></b>
                            </div>
                        </div>
                        <br>
                        <small class="ms-3"><?php echo e($schedule->cinema->location); ?></small>
                        <div class="d-flex gap-3 ps-3 my-2">
                            <?php $__currentLoopData = $schedule->hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hours): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                
                                <div class="btn btn-outline-secondary" style="cursor: pointer" onclick="selectedHour('<?php echo e($schedule->id); ?>','<?php echo e($index); ?>', this)"><?php echo e($hours); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <hr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
                
                <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI TIKET</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        // menyimpan element sebelumnya yg pernah di klik
        let elementBefore= null;
        function selectedHour(scheduleId,hourId,el ){
            // jika element sebelumnya ada ,dan skeranga pindah ke element lain kliknya , ubah element sblmnya jd putih lg

            if(elementBefore){
                // ubah styling css: style.porterty
                elementBefore.style.background= "";
                elementBefore.style.color= "";
                // property css kebab ( border-color) di js jadi camel(boderColor)
                elementBefore.style.borderColor="";
            }
            el.style.background='#112646';
            el.style.color= "white";
            el.style.borderColor='#112646';
            // update elemetn sebelumnya pake element baru
            elementBefore = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTicket = document.querySelector("#btnTicket");
            // kasi warna biru ke div wrap dan hilangkan wran abu
            // warna abu dari 'bg-light' class boostrap
            wrapBtn.classList.remove('bg-light');
            wrapBtn.style.background="#112646";
            //siapakn route

            let url ="<?php echo e(route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId'])); ?>"
            .replace(':scheduleId', scheduleId) // ubah parameter (:) dengan value dari js
            .replace(':hourId', hourId);
            // isi url ke href btnTicket
            btnTicket.href=url;
            btnTicket.style.color= 'white';

        }
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\detail-film.blade.php ENDPATH**/ ?>