@extends('templates.app')

@section('content')
    <div class="container">
        <div class="card my-5">
            <div class="card-body align-items-center">
                <form action="{{ Route('staff.schedules.update',$schedule->id) }}" method="POST">
                    <div class="modal-body">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label for="cinema_id" class="col-form-label">Bioskop:</label>
                            {{-- Disabled: tidak boleh diisi/diubah valueny --}}
                            <input name="cinema_id" id="cinema_id"
                                class="form-select @error('cinema_id')
                                is-invalid
                            @enderror"
                                disabled value="{{ $schedule->cinema->name }}" disabled>
                            @error('cinema_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="message-text" class="col-form-label">Film:</label>
                            <input type="text" class="form-control" name="movie_id" value="{{ $schedule->movie->title }}"
                                disabled>
                            @error('movie_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="price" class="col-form-label">Harga:</label>
                            <input type="number" name="price" id="price"
                                class="form-control @error('price')
                                is-invalid
                            @enderror"
                                value="{{ $schedule->price }}">
                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="hours" class="col-form-label">Jam Tayang:</label>

                            @foreach ($schedule->hours as $index => $hours)
                                <div class="d-flex align-items-center my-2 hour-item">
                                    <input type="time" name="hours[]" id="hours"
                                        class="form-control @if ($errors->has('hours.*')) is-invalid @endif"
                                        value="{{ $hours }}">
                                    @if ($index > 0)
                                        <i class="fa-solid fa-circle-xmark text-danger ms-2" style="cursor: pointer"
                                            onclick="this.closest('.hour-item').remove()"></i>
                                    @endif
                                    {{-- this.closes('.hour-item') : mencari item dengan class hour-item terderkat (diatas componen yg di klik (i) berarti di class hour item nya) --}}
                                    {{-- remove() :  hapus komponen --}}
                                </div>
                            @endforeach

                            @if ($errors->has('hours.*'))
                                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                            @endif
                            <div id="addtionalInput"></div>
                            <span class="text-primary my-3 " style="cursor: pointer;" onclick="addInput()">+ Tambah Input
                                Jam</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary my-3">Send message</button>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function addInput() {
            let content =
                `   <div class="d-flex align-items-center my-2 hour-aditional">
                    <input type="time" name="hours[]" id="hours"
                        class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                    <i class="fa-solid fa-circle-xmark text-danger ms-2" style="cursor: pointer" onclick="this.closest('.hour-aditional').remove()"></i>
                </div>`;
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
