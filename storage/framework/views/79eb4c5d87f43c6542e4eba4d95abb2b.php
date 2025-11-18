<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success">
                <?php echo e(Session::get('success')); ?>

            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(Route('admin.movies.create')); ?>" class="btn btn-success">Tambah Data</a>
            <a href="<?php echo e(Route('admin.movies.export')); ?>" class="ms-3 btn btn-secondary">Export (.xlsx)</a>
            <a href="<?php echo e(Route('admin.movies.recyclebin')); ?>" class="ms-3 btn btn-warning">Recyclebin</a>
        </div>
        <h5 class="mt-3">Data Film</h5>
        <table class="table table-bordered" id="movieTable">
            <thead>
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>

            </tbody>

        </table>
        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        $(function(){
            // $mengambil jquery JSON
            // membuat tampilan datatable di id="movieTable"
            $('#movieTable').DataTable({
                // memberi tanda load pas lagi memproses controller
                processing : true,
                // data yang disajikan di proses dicontroller (server side)
                serverside: true,
                // route untuk menuju controller yg memproses datatable
                ajax: "<?php echo e(route('admin.movies.datatables')); ?>",
                // menentukan urutan tanda
                columns: [
                    // {data : namaDataAtauNamaColumn, name: namaDataAtauNamaColumn , orderable: TRUE/FALSE, searchable : TRUE/FALSE}
                    {data: 'DT_RowIndex',name:'DT_RowIndex',orderable: false, searchable: false},
                    {data: 'imgPoster',name:'imgPoster',orderable: false, searchable: false},
                    {data: 'title',name:'title',orderable: true, searchable: true},
                    {data: 'activedBadge',name:'activedBadge',orderable: true, searchable: true},
                    {data: 'buttons',name:'buttons',orderable: true, searchable: false},
                    //
                ]
            })
        })
    </script>
    <script>
        // mengisi stack
        function showModal(movie) {
            console.log(movie.actived);
            // mengambil image dengan fungsi php
            let image = "<?php echo e(asset('storage/')); ?>" + "/" + movie.poster;
            // cosole.log(it)
            // backtip (``) : menyimpan string yg berbaris -baris, ada enternya
            let content = ``;
            if (movie.actived == 1) {
                content = `
                        <img src="${image}" width="120" class="d-block mx-auto my-2 img-thumbnail img-thumbnail" style="border-color : green">
                        <ul>
                            <li>Judul Film : ${movie.title}</li>
                            <li>Durasi Film : ${movie.duration}</li>
                            <li>Genre Film : ${movie.genre}</li>
                            <li>Sutradara  : ${movie.director}</li>
                            <li>Usia Minimal : <span class="badge badge-danger" >${movie.age_rating}</span></li>
                            <li>Sinopsis : ${movie.description}</li>
                        </ul>
                        `
            } else {
                content = `
                        <img src="${image}" width="120" class="d-block mx-auto my-2 img-thumbnail img-thumbnail" style="border-color : red">
                        <ul>
                            <li>Judul Film : ${movie.title}</li>
                            <li>Durasi Film : ${movie.duration}</li>
                            <li>Genre Film : ${movie.genre}</li>
                            <li>Sutradara  : ${movie.director}</li>
                            <li>Usia Minimal : <span class="badge badge-danger" >${movie.age_rating}</span></li>
                            <li>Sinopsis : ${movie.description}</li>
                        </ul>
                        `
            }
            // panggil element HTML yang akan diisi konten diatas : document.querySelector()
            let modalDetailBody = document.querySelector('#modalDetailBody');
            // isi konten HTML : innerHTML
            modalDetailBody.innerHTML = content;
            // panggil element HTML bagian modal
            let modalDetail = document.querySelector("#modalDetail");
            // munculkan modal boostrap
            new bootstrap.Modal(modalDetail).show();

        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views/admin/movie/index.blade.php ENDPATH**/ ?>