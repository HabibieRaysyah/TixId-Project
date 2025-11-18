<?php $__env->startSection('content'); ?>
<div class="container card my-5 p-4">
    <div class="card-body">
        <h5 class="text-center">SElesaikan Pembayaran</h5>
        <img src="<?php echo e(asset('storage/' . $ticket->ticketPayment->barcode)); ?>" alt="" class="d-block mx-auto mb-4">
        <div class="w-50 d-block mx-auto">
            <div class="d-flex justify-content-between">
                <p><?php echo e($ticket->quantity); ?> Tiket</p>
                
                <p><b><?php echo e(implode(',', $ticket->rows_of_seats)); ?></b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Harga Tikett</p>
                
                <p><b>Rp. <?php echo e(number_format($ticket->schedule->price, 0, ',', '.')); ?></b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Biaya Layanan</p>
                
                <p><b>Rp. 4.000 X<?php echo e($ticket->quantity); ?></b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Promo</p>
                
                <?php if($ticket->promo_id != null): ?>
                    <p><b><?php echo e($ticket->promo->type == 'percent' ? $ticket->promo->discount . '%' : 'Rp.' . number_format($ticket->promo->discount, 0, ',', '.')); ?></b>
                    </p>
                <?php else: ?>
                    <p><b>-</b></p>
                <?php endif; ?>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <p>Total :</p>
                <?php
                    $price = $ticket->total_price + $ticket->service_fee;
                ?>
                <p><b>Rp. <?php echo e(number_format($price, 0, ',', '.')); ?></b></p>
            </div>

            <form method="POST" action="<?php echo e(route('tickets.payment.proof', $ticket->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field("PATCH"); ?>
                <button type="submit" class="btn btn-primary btn-lg btn-block">Sudah Dibayar</button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\payment.blade.php ENDPATH**/ ?>