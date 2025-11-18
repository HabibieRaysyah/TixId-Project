            

            <?php $__env->startSection('content'); ?>
                <form class="w-75 d-block mx-auto my-5" method="post" action="<?php echo e(route('staff.promos.update', $promo->id)); ?>">
                    <?php if(Session::get('failed')): ?>
                        <div class="alert alert-danger w-100"><?php echo e(Session::get('failed')); ?></div>
                    <?php endif; ?>
                    
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <!-- Email input -->
                    <?php $__errorArgs = ['kode_promo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger">
                            <?php echo e($message); ?>

                        </small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" id="form3Example3" class="form-control <?php $__errorArgs = ['kode_promo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            name="kode_promo" value="<?php echo e($promo->promo_code); ?>" />
                        <label class="form-label" for="form3Example3">Kode Promo</label>
                    </div>
                    <!-- Email input -->
                    <?php $__errorArgs = ['jumlah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text-danger">
                            <?php echo e($message); ?>

                        </small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" id="form3Example3" class="form-control <?php $__errorArgs = ['jumlah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            name="jumlah" value="<?php echo e($promo->discount); ?>" />
                        <label class="form-label" for="form3Example3">jumlah Promo</label>
                    </div>



                    <!-- Email input -->
                    <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <small class="text_danger">
                            <?php echo e($message); ?>

                        </small>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <label for="type">Tipe Promo</label>
                        <select class="form-select" name="type" aria-label="Default select example">
                            <option <?php if($promo->type == 'percent'): ?> selected <?php endif; ?> value="percent">%</option>
                            <option <?php if($promo->type == 'rupiah'): ?> selected <?php endif; ?> value="rupiah">Rupiah</option>
                        </select>
                    </div>

                    <!-- Submit button -->
                    <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block mb-4">Sign up</button>
                </form>
            <?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\staff\promos\edit.blade.php ENDPATH**/ ?>