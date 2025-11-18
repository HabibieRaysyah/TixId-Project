<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bukti Pembelian Tiket</title>
    <style>
        .wrapper {
            width: 300px;
            display: block;
            margin: 20px auto;
            border: 1px solid #eaeaea;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php $__currentLoopData = $ticket["rows_of_seats"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kursi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="margin-bottom: 10px">
                <b><?php echo e($ticket['schedule']['cinema']['name']); ?></b>
                <hr>
                <b><?php echo e($ticket['schedule']['movie']['title']); ?></b>
                <p>Tanggal <?php echo e(\Carbon\Carbon::parse($ticket['ticket_payment']['booked_date'])->format('d F , Y')); ?></p>
                <p>Waktu : <?php echo e(\Carbon\Carbon::parse($ticket['hour'])->format('H:i')); ?></p>
                <p>Kursi : <?php echo e($kursi); ?></p>
                <p>Harga Tiket: Rp. <?php echo e(number_format($ticket['schedule']['price'], 0, ',', '.')); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</body>

</html>
<?php /**PATH C:\laragon\www\tixid\resources\views\schedule\pdf.blade.php ENDPATH**/ ?>