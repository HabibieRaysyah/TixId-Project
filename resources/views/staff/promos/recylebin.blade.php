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
            <a href="{{ Route('staff.promos.index') }}" class="btn btn-link">Kembali</a>
        </div>
        <div class="d-flex justify-content-end">
            <table class="table table-responsive table-bordered mt-3">
                <tr>
                    <th>id</th>
                    <th>Kode</th>
                    <th>Total Potongan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                @forelse ($promos as $key => $promo)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $promo['promo_code'] }}</td>
                        <td>
                            @if ($promo->type == 'rupiah')
                                Rp.
                            @endif
                            {{ number_format($promo['discount'], 0, ',', '.') }}
                            @if ($promo->type == 'percent')
                                %
                            @endif
                        </td>
                        <td>
                            @if ($promo->actived == 1)
                                <div class="badge badge-success">Aktif</div>
                            @else
                                <div class="badge badge-danger">Non-Aktif</div>
                            @endif
                        </td>
                        <td class="d-flex justify-content-center">

                            <form action="{{ Route('staff.promos.restore', $promo->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary">Restore</button>
                            </form>
                            <form action="{{ Route('staff.promos.deletepermanent', $promo->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" href="" class="btn btn-danger ms-2">Delete Permanent</button>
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
