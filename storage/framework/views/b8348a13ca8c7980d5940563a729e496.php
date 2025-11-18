<?php $__env->startSection('content'); ?>
    <div class="container card my-5 p-4" style="margin-bottom: 10% !important">
        <div class="card-body">
            <b>
                <?php echo e($schedule->cinema->name); ?>

            </b>
            <br>
            <b>
                <?php echo e(\Carbon\Carbon::now()->format('d M, Y')); ?> || <?php echo e($hour); ?>

            </b>
            <div class="d-flex justify-content-center">
                <div class="row w-50">
                    <div class="col-4 d-flex">
                        <div style=" width: 25PX; height: 25PX; background: #112646"></div>
                        <p class="ms-2">kursi kosong</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style=" width: 25PX; height: 25PX; background: #eaeaea"></div>
                        <p class="ms-2">kursi terjual</p>
                    </div>
                    <div class="col-4 d-flex">
                        <div style=" width: 25PX; height: 25PX; background: #3e85ef"></div>
                        <p class="ms-2">kursi Dipilih</p>
                    </div>
                </div>
            </div>
        </div>
        <?php
            // membuat array isi A-H untuk baris ,1-18 untuk nomor kursi
            $row = range('A', 'H');
            $col = range(1, 18);
        ?>

        <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $baris): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="d-flex justify-content-center my-1">
                
                <?php $__currentLoopData = $col; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kursi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if($kursi == 7): ?>
                        <div style="width: 35px"></div>
                    <?php endif; ?>
                    <?php
                        $seat = $baris . '-' . $kursi;
                    ?>
                    
                    <?php if(in_array($seat, $seatsFormat)): ?>
                        <div style="background: #898080; border-radius: 10px; width: 50px; height: 45px; text-align: center; cursor: pointer;"
                            class="p-2 mx-1 text-dark">
                            <span style="font-size: 12px;"><?php echo e($baris); ?>-<?php echo e($kursi); ?></span>
                        </div>
                    <?php else: ?>
                        
                        <div style="background: #112646; border-radius: 10px; width: 50px; height: 45px; text-align: center; cursor: pointer;"
                            class="p-2 mx-1 text-white"
                            onclick="selectedSeat('<?php echo e($schedule->price); ?>','<?php echo e($baris); ?>','<?php echo e($kursi); ?>', this)">
                            <span style="font-size: 12px;"><?php echo e($baris); ?>-<?php echo e($kursi); ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>


    <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
        <b class="text-center p-3">LAYAR BIOSKOP</b>
        <div class="row" style="border: 1px solid #d1d1d1">
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Total Harga</p>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 text-center" style="border: 1px solid #d1d1d1">
                <p>Kursi Dipilih</p>
                <h5 id="selectedSeats">-</h5>
            </div>
        </div>
        <div class="pt-2">
            
            <input type="hidden" name="user_id" value="<?php echo e(Auth::user()->id); ?>" id="user_id">
            <input type="hidden" name="schedule_id" value="<?php echo e($schedule->id); ?>" id="schedule_id">
            <input type="hidden" name="hour" value="<?php echo e($hour); ?>" id="hour">
            <div style="color: black; font-weight: bold; cursor: not-allowed;" class="w-100 text-center" id="btnOrder">
                RINGKASAN PEMESANAN</div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        // array data kursi yg sudah dipilih
        let seats = [];
        let totalPriceData = null;

        function selectedSeat(price, row, col, el) {
            // membuat A-1 sesuai row dan col yg dipilih
            let seatItem = row + "-" + col;
            // cek apakah kursi ini udah ada di array seats
            let indexSeats = seats.indexOf(seatItem);
            // jika ada akan muncul index nya jika gada -1
            if (indexSeats == -1) {
                // kalau gaada simpen kursi yg dipilih ke array
                seats.push(seatItem);
                // kasi warna biru muda ke element yg dipilih
                el.style.background = '#3e85ef';
            } else {
                // kalau ada di array artanya klik kali ini untuk membatalakan pilihan (klikan ke 2 pada kursi)
                seats.splice(indexSeats, 1); // hapus item dari array
                // kembalikan warna ke biru tua
                el.style.background = "#112646"
            }
            // menghitung totaol harga sesuai kursi yg Dipilih
            let totalPrice = price * (seats.length); // seats.length : jumlah item array
            totalPriceData = totalPrice;
            let totalPriceEl = document.querySelector('#totalPrice');
            totalPriceEl.innerText = "Rp." + totalPrice.toLocaleString();
            // memunculkan daftar kursi yg dipilih
            let selectedSeatEl = document.querySelector('#selectedSeats');
            // seats.join(",") mengubah array jd string , dipisahkan dengan tanda tertentu
            selectedSeatEl.innerText = seats.join(",");

            let btnOrder = document.querySelector('#btnOrder');
            if (seats.length > 0) {
                // jika seats nya arguments lebih/sama dengan 1 aktifkan order dan tambah fungsi  onclick untuk proses data tiket
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTicketData;
            } else {
                // jika seats nya arguments lebih/sama dengan 1 aktifkan order dan tambah fungsi  onclick untuk proses data tiket
                btnOrder.style.background = '';
                btnOrder.style.color = '';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicketData() {
            // AJAX : asynchronus javascript and xml, jika mau akses data  ke server melalui js gunakan method ajax({}), bisa diguanakan hanya melalui Jquery();
            $.ajax({
                // routeing untuk akses data
                url: "<?php echo e(route('tickets.store')); ?>",
                // http method
                method: "POST",
                data: { // data yang di kirimkan (diambil pake Request $request)
                    _token: "<?php echo e(csrf_token()); ?>",
                    user_id: $("#user_id").val(),
                    schedule_id: $('#schedule_id').val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPriceData,
                    hour: $("#hour").val()
                },
                success: function(response, message) {
                    console.log(response)
                    // jika berhasil menambahkan data
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`
                },
                error: function(message) {
                    console.log(message);
                    alert('Terjadi kesalahan saat membuat data ticket!');
                },
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\schedule\show-seats.blade.php ENDPATH**/ ?>