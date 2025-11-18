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
                <button type="button" data-bs-toggle="modal" data-bs-target="#modalAdd" class="btn btn-success">Tambah
                    Data</button>
                <a href="{{Route('staff.schedules.export')}}" class="ms-3 btn btn-secondary">Export (.xlxs)</a>
                <a href="{{Route('staff.schedules.recyclebin')}}" class="ms-3 btn btn-warning">RecycleBin</a>
            </div>
        </div>
            <table class="table table-responsive table-bordered mt-3" id="scheduleTable">
                <thead>
                <tr>
                    <th>id</th>
                    <th>Nama Bioskop</th>
                    <th>Judul Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    <div class="modal fade" id="modalAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">TambahData</h5>
                </div>
                <form action="{{ Route('staff.schedules.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="cinema_id" class="col-form-label">Bioskop</label>
                            <select name="cinema_id" id="cinema_id"
                                class="form-select @error('cinema_id')
                                is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Bioskop</option>
                                @foreach ($cinemas as $key => $cinema)
                                    {{-- jumlah opsi select sesuai data cinemas --}}
                                    {{-- FK cinema_id menyimapan id  jd value ['id'] tp munculkan ['name'] --}}
                                    <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                                @endforeach
                            </select>
                            @error('cinema_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="col-form-label">Film:</label>
                            <select name="movie_id" id="movie_id"
                                class="form-select @error('movie_id')
                              is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Film</option>
                                @foreach ($movies as $key => $movie)
                                    <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                                @endforeach
                            </select>
                            @error('movie_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Harga:</label>
                            <input type="number" name="price" id="price"
                                class="form-control @error('price')
                                is-invalid
                            @enderror">
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Jam Tayang:</label>
                            @if ($errors->has('hours.*'))
                                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                            @endif
                            <input type="time" name="hours[]" id="hours"
                                class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                            <div id="addtionalInput"></div>
                            <span class="text-primary my-3" style="cursor: pointer;" onclick="addInput()">+ Tambah Input
                                Jam</span>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Send message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
        <div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">TambahData</h5>
                </div>
                <form action="{{ Route('staff.schedules.store') }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <label for="cinema_id" class="col-form-label">Bioskop</label>
                            <select name="cinema_id" id="cinema_id"
                                class="form-select @error('cinema_id')
                                is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Bioskop</option>
                                @foreach ($cinemas as $key => $cinema)
                                    {{-- jumlah opsi select sesuai data cinemas --}}
                                    {{-- FK cinema_id menyimapan id  jd value ['id'] tp munculkan ['name'] --}}
                                    <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                                @endforeach
                            </select>
                            @error('cinema_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="col-form-label">Film:</label>
                            <select name="movie_id" id="movie_id"
                                class="form-select @error('movie_id')
                              is-invalid
                            @enderror">
                                <option disabled hidden selected>Pilih Film</option>
                                @foreach ($movies as $key => $movie)
                                    <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                                @endforeach
                            </select>
                            @error('movie_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Harga:</label>
                            <input type="number" name="price" id="price"
                                class="form-control @error('price')
                                is-invalid
                            @enderror">
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Jam Tayang:</label>
                            @if ($errors->has('hours.*'))
                                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                            @endif
                            <input type="time" name="hours[]" id="hours"
                                class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                            <div id="addtionalInput"></div>
                            <span class="text-primary my-3" style="cursor: pointer;" onclick="addInput()">+ Tambah Input
                                Jam</span>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Send message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function(){
            $('#scheduleTable').DataTable({
                processing: true,
                serverside: true,
                ajax: "{{ Route('staff.schedules.datatables') }}",
                columns : [
                    {data: 'DT_RowIndex',name:'DT_RowIndex',orderable: false, searchable: false},
                    {data: 'nameCinema',name:'nameCinema',orderable: true, searchable: true},
                    {data: 'titleMovie',name:'titleMovie',orderable: true, searchable: true},
                    {data: 'price',name:'price',orderable: true, searchable: true},
                    {data: 'hours',name:'hours',orderable: true, searchable: true},
                    {data: 'buttons',name:'buttons',orderable: true, searchable: false},
                ]
            })
        })
    </script>
    <script>
        function addInput() {
            let content =
                `<input type="time" name="hours[]" id="hours" class="form-control @error('hours') is-invalid @enderror my-2">`;
            //ambil wadah
            let wrap = document.querySelector('#addtionalInput');
            // simpan konten, tp gunakan += agar konten terus bertambah bukan mengubah
            wrap.innerHTML += content;
        }
    </script>
    {{-- pengkodisian php cek error jika terjadi err apapun : $errors->any() --}}
    @if ($errors->any())
        <Script>
            // panggil modal
            let modalAdd = document.querySelector('#modalAdd');
            // munculkan modal lg, lewatjs
            new bootstrap.Modal(modalAdd).show();
        </Script>
    @endif
@endpush
