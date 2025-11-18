@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                        type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Tiket
                        Aktif</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane"
                        type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Tiket Tidak
                        Aktif</button>
                </li>

            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                    tabindex="0">
                    <h5 class="my-4">Data Tiket AKtif , {{ Auth::user()->name }}</h5>
                    @foreach ($ticketActive as $ta)
                        <div class="card w-25">
                            <div class="card-body">
                                <h5>{{ $ta->schedule->cinema->name }}</h5>
                                <hr>
                                <h3 class="text-success">TICKET ACTIVE</h3>
                                <p>Movie : <b>{{ $ta->schedule->movie->title }}</b>
                                </p>
                                <p>Tanggal :
                                    <b>{{ \Carbon\Carbon::parse($ta->ticketPayment->booked_date)->format('d F , Y') }}</b>
                                </p>
                                <p>Waktu : <b>{{ \Carbon\Carbon::parse($ta->hour)->format('H:i') }}</b></p>
                                <p>Kursi : <b>
                                        @foreach ($ta->rows_of_seats as $kursi)
                                            {{ $kursi . ' ' }}
                                        @endforeach
                                    </b></p>
                                <p>Harga Tiket : <b> Rp. {{ number_format($ta->schedule->price, 0, ',', '.') }}</b></p>
                                <a href="{{ route('tickets.export.pdf', $ta->id) }}" class="btn btn-link">Download
                                    (.pdf)</a>
                            </div>
                    @endforeach
                </div>
            </div>
            <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                <h5 class="my-4">Data Tiket Kadaluarsa , {{ Auth::user()->name }}</h5>
                <div class="d-flex">
                    @foreach ($ticketNonActive as $tna)
                        <div class="ms-3 card w-25">
                            <div class="card-body">
                                <h5>{{ $tna->schedule->cinema->name }}</h5>
                                <hr>
                                <h3 class="text-danger">TICKET NON ACTIVE</h3>
                                <p>Movie : <b>{{ $tna->schedule->movie->title }}</b>
                                </p>
                                <p>Tnanggal :
                                    <b>{{ \Carbon\Carbon::parse($tna->ticketPayment->booked_date)->format('d F , Y') }}</b>
                                </p>
                                <p>Waktu : <b>{{ \Carbon\Carbon::parse($tna->hour)->format('H:i') }}</b></p>
                                <p>Kursi : <b>
                                        @foreach ($tna->rows_of_seats as $kursi)
                                            {{ $kursi . ' ' }}
                                        @endforeach
                                    </b></p>
                                <p>Harga Tiket : <b> Rp. {{ number_format($tna->schedule->price, 0, ',', '.') }}</b></p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
