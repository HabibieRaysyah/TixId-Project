<?php $__env->startSection('content'); ?>
    <div class="card w-50 d-block mx-auto my-5 p-4">
        <div class="card-body">
            <a href="<?php echo e(route('tickets.export.pdf', $ticket->id)); ?>" class="btn btn-seconadary">Unduh (.pdf)</a>
            
            <h3 class="text-right"><b><?php echo e($ticket->schedule->cinema->name); ?></b></h3>
            <hr>
            <?php $__currentLoopData = $ticket->rows_of_seats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kursi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="w-100">
                    <b><?php echo e($ticket->schedule->movie->title); ?></b>
                    <p>Tanggal <?php echo e(\Carbon\Carbon::parse($ticket->ticketPayment->booked_date)->format('d F , Y')); ?></p>
                    <p>Waktu : <?php echo e(\Carbon\Carbon::parse($ticket->hour)->format('H:i')); ?></p>
                    <p>Kursi : <?php echo e($kursi); ?></p>
                    <p>Harga Tiket: Rp. <?php echo e(number_format($ticket->schedule->price, 0, ',', '.')); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\ticket-receipt.blade.php ENDPATH**/ ?>