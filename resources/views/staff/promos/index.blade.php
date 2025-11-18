@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ session::get('failed') }}</div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex">
            <a href="{{ Route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ Route('staff.promos.export') }}" class="ms-3 btn btn-secondary">Export (.xlxs)</a>
            <a href="{{ Route('staff.promos.recyclebin') }}" class="ms-3 btn btn-warning">Recyclebin</a>
        </div>
        <table class="table table-responsive table-bordered mt-3" id="promoTable">
            <thead>
            <tr>
                <th>id</th>
                <th>Kode</th>
                <th>Total Potongan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
        </div>
    @endsection

    @push('script')
        <script>
            $(function() {
                $('#promoTable').DataTable({
                    processing: true,
                    serverside : true,
                    ajax: "{{ route('staff.promos.datatables') }}",
                    columns: [
                    {data: 'DT_RowIndex',name:'DT_RowIndex',orderable: false, searchable: false},
                    {data: 'promo_code',name:'promo_code',orderable: true, searchable: true},
                    {data: 'totaldiscount',name:'email',orderable: true, searchable: true},
                    {data: 'statusBadge',name:'statusBadge',orderable: true, searchable: true},
                    {data: 'buttons',name:'buttons',orderable: true, searchable: false},
                    ]
                })
            })
        </script>
    @endpush
