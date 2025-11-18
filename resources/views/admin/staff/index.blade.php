@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex">
            <a href="{{ Route('admin.staff.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ Route('admin.staff.export') }}" class="ms-3 btn btn-secondary">Export (.xlsx)</a>
            <a href="{{ Route('admin.staff.recyclebin') }}" class="ms-3 btn btn-warning">recyclebin</a>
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
@endsection

@push('script')
    <script>
        $(function(){
            $('#petugasTable').DataTable({
                processing : true,
                serverside: true,
                ajax : "{{ Route('admin.staff.datatables') }}",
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
@endpush
