@extends('templates.app')

@section('content')
    <div class="container my-5">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ Route('admin.movies.index') }}" class="btn btn-link">Kembali</a>
        </div>
        <h5 class="mt-3">Data Film</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @forelse ($movies as $key => $movie)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><img src="{{ asset('storage/' . $movie->poster) }}" alt="" style="width:auto; height: 100px;">
                    </td>
                    <td>{{ $movie->title }}</td>
                    <td>
                        @if ($movie->actived == 1)
                            <div class="badge badge-success">Actived</div>
                        @else
                            <div class="badge badge-danger">No-Actived</div>
                        @endif
                    </td>
                    <td class="d-flex ">
                        <a href="{{ Route('admin.movies.restore', $movie->id) }}" class="btn btn-primary">Restore</a>
                        <a href="{{ Route('admin.movies.deletepermanent', $movie->id) }}"
                            class="btn btn-danger ms-3">DeletePermanent</a>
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
            </table>
        </div>
    @endsection
