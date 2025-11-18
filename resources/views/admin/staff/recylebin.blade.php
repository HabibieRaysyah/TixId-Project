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
            <a href="{{ Route('admin.staff.index') }}" class="btn btn-link">Kembali</a>
        </div>
        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Nama Staff</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>

                    @forelse ($users as $key => $user)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <p class="badge badge-success">{{ $user->role }}</p>
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ Route('admin.staff.restore', $user->id) }}" class="btn btn-primary">Restore</a>
                        <a href="{{ Route('admin.staff.deletepermanent', $user->id) }}" class="btn btn-danger ms-3">Delete
                            Permanent</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-5 text-secondary">
                        <h1>Data Tidak Ada</h1>
                        <i class="fa-solid fa-trash" style="font-size: 100px"></i>
                    </td>
                </tr>
                @endforelse
                </tr>
            </table>
        </div>
    </div>
@endsection
