@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="d-flex justify-content-center">
            @if (Session::get('success'))
                <div class="alert alert-danger">{{ Session::get('success') }}</div>
            @endif
            <div>
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <i class="fa-solid fa-location-dot me-3"></i>{!! $schedules[0]['cinema']['location'] ?? '<h1>Tidak ada Film </h1>' !!}
                        </div>
                        <hr>
                        @foreach ($schedules as $schedule)
                            <div class="my-2">
                                <div class="d-flex">
                                    <div style="width: 150px; height: 200px;">
                                        <img src="{{ asset('storage/' . $schedule->movie->poster) }}" alt=""
                                            class="w-100">
                                    </div>
                                    <div class="ms-5 mt-4 ">
                                        <h5>{{ $schedule->movie->title }}</h5>
                                        <table>
                                            <tr>
                                                <td><b class="text-secondary">Genre</b></td>
                                                <td class="px-3"></td>
                                                <td>{{ $schedule->movie->genre }}</td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Durasi</b></td>
                                                <td class="px-3"></td>
                                                <td>{{ $schedule->movie->duration }}</td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Sutradara</b></td>
                                                <td class="px-3"></td>
                                                <td>{{ $schedule->movie->director }}</td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Rating Usia</b></td>
                                                <td class="px-3"></td>
                                                <td><span class="badge bg-danger">{{ $schedule->movie->age_rating }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><b class="text-secondary">Description</b></td>
                                                <td class="px-3"></td>
                                                <td style="max-width: 500px;">
                                                    {{ Str::limit($schedule->movie->description, 250, '...') }}
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="w-100 my-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <b>Rp. {{ number_format($schedule->price, 0, ',', '.') }}</b>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="d-flex gap-3 ps-3 my-2">
                                        @foreach ($schedule->hours as $index => $hours)
                                            {{-- this : mengirimkan element html ini ke js untuk di manipulasi --}}
                                            <div class="btn btn-outline-secondary" style="cursor: pointer"
                                                onclick="selectedHour('{{ $schedule->id }}','{{ $index }}', this)">
                                                {{ $hours }}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                            <hr>
                        @endforeach
                    </div>
                    <div class="w-100 p-2 bg-light text-center fixed-bottom " id="wrapBtn">
                        {{-- disbaled button = kalau di a href (javascript:void(0)) --}}
                        <a href="javascript:void(0)" id="btnTicket"><i class="fa-solid fa-ticket"></i> BELI
                            TIKET</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // menyimpan element sebelumnya yg pernah di klik
        let elementBefore = null;

        function selectedHour(scheduleId, hourId, el) {
            // jika element sebelumnya ada ,dan skeranga pindah ke element lain kliknya , ubah element sblmnya jd putih lg

            if (elementBefore) {
                // ubah styling css: style.porterty
                elementBefore.style.background = "";
                elementBefore.style.color = "";
                // property css kebab ( border-color) di js jadi camel(boderColor)
                elementBefore.style.borderColor = "";
            }
            el.style.background = '#112646';
            el.style.color = "white";
            el.style.borderColor = '#112646';
            // update elemetn sebelumnya pake element baru
            elementBefore = el;

            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTicket = document.querySelector("#btnTicket");
            // kasi warna biru ke div wrap dan hilangkan wran abu
            // warna abu dari 'bg-light' class boostrap
            wrapBtn.classList.remove('bg-light');
            wrapBtn.style.background = "#112646";
            //siapakn route

            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                .replace(':scheduleId', scheduleId) // ubah parameter (:) dengan value dari js
                .replace(':hourId', hourId);
            // isi url ke href btnTicket
            btnTicket.href = url;
            btnTicket.style.color = 'white';

        }


    </script>
@endpush
