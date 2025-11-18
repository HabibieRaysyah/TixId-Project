@extends('templates.app')

@section('content')
    <div class="container card my-5 p-4">
        <div class="card-body">
            <h3 class="text-center mb-4">Ringkasan Order</h3>
            <div class="d-flex justify-content-center mt-3">
                <div class="me-3">
                    <img src="{{ asset('storage/' . $ticket->schedule->movie->poster) }}" width="140" alt="">
                </div>

                <div>
                    <h4 class="text-warning">{{ $ticket->schedule->cinema->name }}</h4>
                    <h4 class="text-warning">{{ $ticket->schedule->movie->title }}</h4>
                    <table>
                        <tr>
                            <td class="text-secondary"><b>Genre :</b></td>
                            <td>{{ $ticket->schedule->movie->genre }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>Durasi :</b></td>
                            <td>{{ $ticket->schedule->movie->duration }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>Sutradara :</b></td>
                            <td>{{ $ticket->schedule->movie->director }}</td>
                        </tr>
                        <tr>
                            <td class="text-secondary"><b>RatingUsia :</b></td>
                            <td class="badge bg-danger"> {{ $ticket->schedule->movie->age_rating }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <h2 class="text-secondary my-4">NOMOR PESANAN: {{ $ticket->id }}</h2>
            <hr>
            <b>Detail Transaksi</b>
            <table>
                <tr>
                    <td>2 Tiket</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>{{ implode(',', $ticket->rows_of_seats) }} </b></td>
                </tr>
                <tr>
                    <td>Kursi Leguler</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>Rp.{{ number_format($ticket->schedule->price,0,',','.') }} <span class="text-secondary badge bg-dangger">x{{ $ticket->quantity }}</span></b>
                    </td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td style="padding: 0 30px"></td>
                    <td><b>Rp.4000 </b> <span class="text-secondary">x{{ $ticket->quantity }}</span>
                    </td>
                </tr>
            </table>
            <hr>
            <p><b>Pilih Promo :</b></p>
            <select class="form-select" name="promo_id" id="promo_id">
                <option hidden selected disabled>Pilih Promo</option>
                @foreach ($promos as $promo )
                <option value="{{ $promo->id }}">{{ $promo->promo_code }} - {{ $promo->type == 'percent' ? $promo->discount. '%': 'Rp.'. number_format($promo->discount,0,',','.') }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="fixed-bottom w-100 p-4 text-center text-white" style="cursor: pointer;background-color : #112646 !important" onclick="createBarcode({{ $ticket->id }})">BAYAR SEKARANG</div>
@endsection

@push('script')
    <script>
        function createBarcode(ticketId){
            let promo= $('#promo_id').val();
            $.ajax({
                url: "{{ route('tickets.barcode', ['ticketId'=> ':ticketId']) }}".replace(":ticketId",ticketId),
                method: 'POST',
                data : {
                    _token: '{{ csrf_token() }}',
                    promo_id: promo,
                },
                success: function(response){
                    window.location.href = `/tickets/${ticketId}/payment`;
                },
                error: function(message) {
                    console.log(message);
                    alert('Gagal membuat barcode pembayaran!');
                },
            })
        }
    </script>
@endpush
