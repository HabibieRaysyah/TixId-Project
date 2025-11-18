@extends('templates.app')

@section('content')
    <div class="card w-50 d-block mx-auto my-5 p-4">
        <div class="card-body">
            <a href="{{ route('tickets.export.pdf', $ticket->id) }}" class="btn btn-seconadary">Unduh (.pdf)</a>
            {{-- looping berdasarkan jumlah kursi yg dipilih --}}
            <h3 class="text-right"><b>{{ $ticket->schedule->cinema->name }}</b></h3>
            <hr>
            @foreach ($ticket->rows_of_seats as $kursi)
                <div class="w-100">
                    <b>{{ $ticket->schedule->movie->title }}</b>
                    <p>Tanggal {{ \Carbon\Carbon::parse($ticket->ticketPayment->booked_date)->format('d F , Y') }}</p>
                    <p>Waktu : {{ \Carbon\Carbon::parse($ticket->hour)->format('H:i') }}</p>
                    <p>Kursi : {{ $kursi }}</p>
                    <p>Harga Tiket: Rp. {{ number_format($ticket->schedule->price, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
