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
            <a href="{{ Route('admin.cinemas.index') }}" class="btn btn-link">Kembali</a>
        </div>
        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Nama Bioskop</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                    @forelse ($cinemas as $key => $cinema)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $cinema->name }}</td>
                    <td>{{ $cinema->location }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ Route('admin.cinemas.restore', $cinema->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" href="" class="btn btn-primary ms-2">Restore</button>
                        </form>
                        <form action="{{ Route('admin.cinemas.deletepermanent', $cinema->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" href="" class="btn btn-danger ms-2">DeletePermanent</button>
                        </form>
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
