@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-between">
            <div class="justify-content-start">
                <h3 class="">Jadwal Tayang</h3>
            </div>
            <div class="justify-content-end">
                <a href="{{Route('staff.schedules.index')}}" class="ms-3 btn btn-link">Kembali</a>
            </div>
        </div>



        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>

                @forelse ($schedules as $key => $schedule)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $schedule->cinema->name }}</td>
                        <td>{{ $schedule->movie ? $schedule->movie->title : '-' }}</td>
                        <td>Rp. {{ number_format($schedule->price, 0, '.', ',') }}</td>
                        <td>
                            <ul>
                                @foreach ($schedule->hours as $hours)
                                    <li>{{ $hours }}</li>
                                @endforeach           
                            </ul>
                        </td>
                        <td class="d-flex justify-content-center">
                            <form action="{{ Route('staff.schedules.restore', $schedule->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary ms-2">Restore</button>
                            </form>

                            <form action="{{ Route('staff.schedules.deletepermanent', $schedule->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger ms-2">Delete</button>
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
            </table>
        </div>
    </div>

@endsection
