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
            <a href="{{ Route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ Route('admin.cinemas.export') }}" class="ms-3 btn btn-secondary">Export (.xlsx)</a>
            <a href="{{ Route('admin.cinemas.recyclebin') }}" class="ms-3 btn btn-warning">Recyclebin</a>
        </div>
            <table class="table table-responsive table-bordered mt-3" id="cinemaTable">
                <thead>
                <tr>
                    <th>id</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi</th>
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
            $('#cinemaTable').DataTable({
                processing: true,
                serverside: true,
                ajax : "{{ route('admin.cinemas.datatables') }}",
                columns : [
                    {data: 'DT_RowIndex',name:'DT_RowIndex',orderable: false, searchable: false},
                    {data: 'name',name:'name',orderable: true, searchable: true},
                    {data: 'location',name:'location',orderable: true, searchable: true},
                    {data: 'buttons',name:'buttons',orderable: true, searchable: false},
                ]
            })
        })
    </script>
@endpush
