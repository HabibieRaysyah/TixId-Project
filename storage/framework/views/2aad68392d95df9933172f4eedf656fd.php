<?php $__env->startSection('content'); ?>
    <div class="container mt-5">
        <?php if(Session::get('failed')): ?>
            <div class="alert alert-danger"><?php echo e(Session::get('failed')); ?></div>
        <?php endif; ?>
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <div class="d-flex">
            <a href="<?php echo e(Route('admin.staff.create')); ?>" class="btn btn-success">Tambah Data</a>
            <a href="<?php echo e(Route('admin.staff.export')); ?>" class="ms-3 btn btn-secondary">Export (.xlsx)</a>
            <a href="<?php echo e(Route('admin.staff.recyclebin')); ?>" class="ms-3 btn btn-warning">recyclebin</a>
        </div>
            <table class="table table-responsive table-bordered mt-3" id="petugasTable">
                <thead>
                <tr>
                    <th>id</th>
                    <th>Nama Staff</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
    <script>
        $(function(){
            $('#petugasTable').DataTable({
                processing : true,
                serverside: true,
                ajax : "<?php echo e(Route('admin.staff.datatables')); ?>",
                columns : [
                    {data: 'DT_RowIndex',name:'DT_RowIndex',orderable: false, searchable: false},
                    {data: 'name',name:'name',orderable: true, searchable: true},
                    {data: 'email',name:'email',orderable: true, searchable: true},
                    {data: 'statusBadge',name:'statusBadge',orderable: true, searchable: true},
                    {data: 'buttons',name:'buttons',orderable: true, searchable: false},
                ]
            })
        })
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\tixid\resources\views\admin\staff\index.blade.php ENDPATH**/ ?>