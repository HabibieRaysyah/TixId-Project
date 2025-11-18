<?php $__env->startSection('content'); ?>
    <div class="container card my-5 p-4">
        <div class="card-body">
            <h3 class="text-center mb-4">Ringkasan Order</h3>
            <div class="d-flex justify-content-center mt-3">
                <div class="me-3">
                    <img src="<?php echo e(asset('storage/' . $ticket->schedule->movie->poster)); ?>" width="140" alt="">
                </div>

                <div>
                    <h4 class="text-warning"><?php echo e($ticket->schedule->cinema->name); ?></h4>
                    <h4 class="text-warning"><?php echo e($ticket->schedule->movie->title); ?></h4>
                    <table>
                        <tr>
                            <td class="text-secondary"><b>Genre :</b></td>
                            <td><?php echo e($ticket->schedule->movie->genre); ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>Durasi :</b></td>
                            <td><?php echo e($ticket->schedule->movie->duration); ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>Sutradara :</b></td>
                            <td><?php echo e($ticket->schedule->movie->director); ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>RatingUsia :</b></td>
                            <td class="badge bg-danger"> <?php echo e($ticket->schedule->movie->age_rating); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            <h2 class="text-secondary my-4">NOMOR PESANAN: <?php echo e($ticket->id); ?></h2>
            <hr>
            <b>Detail Transaksi</b>
            <table>
                <tr>
                    <td>2 Tiket</td>
                    <td style="padding: 0 30px"></td>
                    <td><b><?php echo e(implode(',', $ticket->rows_of_seats)); ?> </b></td>
                </tr>
                <tr>
                    <td>Kursi Leguler</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>Rp.<?php echo e(number_format($ticket->schedule->price,0,',','.')); ?> <span class="text-secondary badge bg-dangger">x<?php echo e($ticket->quantity); ?></span></b>
                    </td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>Rp.4000 </b> <span class="text-secondary">x<?php echo e($ticket->quantity); ?></span>
                    </td>
                </tr>
            </table>
            <hr>
            <p><b>Pilih Promo :</b></p>
            <select class="form-select" name="promo_id" id="promo_id">
                <option hidden selected disabled>Pilih Promo</option>
                <?php $__currentLoopData = $promos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($promo->id); ?>"><?php echo e($promo->promo_code); ?> - <?php echo e($promo->type == 'percent' ? $promo->discount. '%': 'Rp.'. number_format($promo->discount,0,',','.')); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <div class="fixed-bottom w-100 p-4 text-center text-white" style="cursor: pointer;background-color : #112646 !important" onclick="createBarcode(<?php echo e($ticket->id); ?>)">BAYAR SEKARANG</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        function createBarcode(ticketId){
            let promo= $('#promo_id').val();
            $.ajax({
                url: "<?php echo e(route('tickets.barcode', ['ticketId'=> ':ticketId'])); ?>".replace(":ticketId",ticketId),
                method: 'POST',
                data : {
                    _token: '<?php echo e(csrf_token()); ?>',
                    promo_id: promo,
                },
                success: function(response){
                    window.location.href = `/tickets/${ticketId}/payment`;
                },
                error: function(message) {
                    console.log(message);
                    alert('Gagal membuat barcode pembayaran!');
                },
            })
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\order.blade.php ENDPATH**/ ?>