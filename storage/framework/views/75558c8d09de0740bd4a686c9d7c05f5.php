    

    <?php $__env->startSection('content'); ?>
        <div class="container mt-5">
            <h5>Grafik Pembelian Tiket</h5>
            <div class="row">
                <div class="col-6">
                    <h5>Data Pembelian <?php echo e(now()->format('F')); ?></h5>
                    <canvas id="myChart-bar"></canvas>
                </div>
                <div class="col-6">
                    <h5>Data Berdasarkan Status</h5>
                    <canvas id="myChart-pie"   class="w-50 h-75 ps-5 justify-content-center"></canvas>
                </div>
            </div>
        </div>
    <?php $__env->stopSection(); ?>

    <?php $__env->startPush('script'); ?>
        <script>
            let labelBar = [];
            let dataBar = [];
            let labelPie = [];
            let dataPie = [];
            // ketika html selesai di render , jalankan fungsi js ini
            $(function() {
                $.ajax({
                    url: "<?php echo e(route('admin.tickets.chart')); ?>",
                    method: "GET",
                    success: function(response) {
                        labelBar = response.lables;
                        dataBar = response.data;

                        chartBar(); // PENTING: render chart di sini
                    },
                    error: function(err) {
                        alert('Gagal mengambil data untuk chart Bar!');
                        console.error(err);
                    }
                });
            });

            $(function() {
                $.ajax({
                    url: "<?php echo e(route('admin.movies.chart')); ?>",
                    method: "GET",
                    success: function(response) {
                        labelPie = response.labels;
                        dataPie = response.data;

                        chartPie(); // PENTING: render chart di sini
                    },
                    error: function(err) {
                        alert('Gagal mengambil data untuk chart Bar!');
                        console.error(err);
                    }
                });
            });

            function chartPie() {
                const ctx = document.getElementById('myChart-pie');

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labelPie,
                        datasets: [{
                            label: "Penjualan Tiket Bulann",
                            data: dataPie,
                            backgroundColor: [
                                'rgb(255,99,132)',
                                'rgb(54,162,235)',
                            ],
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });
            }

            function chartBar() {
                const ctx = document.getElementById('myChart-bar');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labelBar,
                        datasets: [{
                            label: "Penjualan Tiket Bulann",
                            data: dataBar,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                begintAtZero: true
                            }
                        },
                        responsive: true
                    }
                });
            }
        </script>
    <?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>