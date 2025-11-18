<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="card my-5">
            <div class="card-body align-items-center">
                <form action="<?php echo e(Route('staff.schedules.update',$schedule->id)); ?>" method="POST">
                    <div class="modal-body">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <div class="form-group">
                            <label for="cinema_id" class="col-form-label">Bioskop:</label>
                            
                            <input name="cinema_id" id="cinema_id"
                                class="form-select <?php $__errorArgs = ['cinema_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                is-invalid
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                disabled value="<?php echo e($schedule->cinema->name); ?>" disabled>
                            <?php $__errorArgs = ['cinema_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="col-form-label">Film:</label>
                            <input type="text" class="form-control" name="movie_id" value="<?php echo e($schedule->movie->title); ?>"
                                disabled>
                            <?php $__errorArgs = ['movie_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Harga:</label>
                            <input type="number" name="price" id="price"
                                class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                is-invalid
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                value="<?php echo e($schedule->price); ?>">
                            <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label for="hours" class="col-form-label">Jam Tayang:</label>

                            <?php $__currentLoopData = $schedule->hours; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hours): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex align-items-center my-2 hour-item">
                                    <input type="time" name="hours[]" id="hours"
                                        class="form-control <?php if($errors->has('hours.*')): ?> is-invalid <?php endif; ?>"
                                        value="<?php echo e($hours); ?>">
                                    <?php if($index > 0): ?>
                                        <i class="fa-solid fa-circle-xmark text-danger ms-2" style="cursor: pointer"
                                            onclick="this.closest('.hour-item').remove()"></i>
                                    <?php endif; ?>
                                    
                                    
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if($errors->has('hours.*')): ?>
                                <small class="text-danger"><?php echo e($errors->first('hours.*')); ?></small>
                            <?php endif; ?>
                            <div id="addtionalInput"></div>
                            <span class="text-primary my-3 " style="cursor: pointer;" onclick="addInput()">+ Tambah Input
                                Jam</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary my-3">Send message</button>

                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        function addInput() {
            let content =
                `   <div class="d-flex align-items-center my-2 hour-aditional">
                    <input type="time" name="hours[]" id="hours"
                        class="form-control <?php if($errors->has('hours.*')): ?> is-invalid <?php endif; ?>">
                    <i class="fa-solid fa-circle-xmark text-danger ms-2" style="cursor: pointer" onclick="this.closest('.hour-aditional').remove()"></i>
                </div>`;
            //ambil wadah
            let wrap = document.querySelector('#addtionalInput');
            // simpan konten, tp gunakan += agar konten terus bertambah bukan mengubah
            wrap.innerHTML += content;
        }
    </script>
    
    <?php if($errors->any()): ?>
        <Script>
            // panggil modal
            let modalAdd = document.querySelector('#modalAdd');
            // munculkan modal lg, lewatjs
            new bootstrap.Modal(modalAdd).show();
        </Script>
    <?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\staff\schedule\edit.blade.php ENDPATH**/ ?>