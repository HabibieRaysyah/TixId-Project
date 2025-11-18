<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Schedule;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Nette\Utils\Json;

use function Symfony\Component\Clock\now;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ticketActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date', now()->format('Y-m-d'))->where('paid_date','<>',null);
        })->get();
        // <> : tidak sama dengan
        $ticketNonActive = Ticket::whereHas('ticketPayment', function($q){
            $q->whereDate('booked_date','<',now()->format('Y-m-d'))->where('paid_date','<>', null);
        })->get();
        return view('ticket.index', compact('ticketActive','ticketNonActive'));
    }

    public function showSeats($schduleId, $hourId)
    {
        $schedule = Schedule::where('id', $schduleId)->with(['cinema', 'movie'])->first();
        $hour = $schedule['hours'][$hourId] ?? '';
        $seats = Ticket::whereHas('ticketPayment', function($q){
            // whereDate: mencari data tanggal
            $q->whereDate('paid_date', now()->format('Y-m-d'));
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        // pluck() : mengambil satu field aja , disimpan ke array
        // ...$seats : spread operator (...) : mengeluarkanarray
        $seatsFormat = array_merge(...$seats);
        // dd($seatsFromat);
        return view('schedule.show-seats', compact('schedule', 'hour','seatsFormat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'schedule_id' => 'required',
            'rows_of_seats' => 'required',
            'quantity' => 'required',
            'total_price' => 'required',
            'hour' => 'required'
        ]);

        $createData = Ticket::create([
            'user_id' => $request->user_id,
            'schedule_id' => $request->schedule_id,
            'rows_of_seats' => $request->rows_of_seats,
            'quantity' => $request->quantity,
            'total_price' => $request->total_price,
            'actived' => 1,
            'service_fee' => 4000 * $request->quantity,
            'hour' => $request->hour
        ]);

        // hasilnya dikirimkan dalam bentuk response json kara nanti dari sini success nya di tangani oleh ajax js
        return response()->json([
            'message' => 'berhasil menambahkan data',
            'data' => $createData,
        ]);
    }

    public function ticketOrder($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule.cinema', 'schedule.movie'])->first();
        $promos = Promo::where('actived', 1)->get();

        return view('schedule.order', compact('ticket', 'promos'));
    }

    public function createBarcode(Request $request, $ticketId)
    {
        $barcodeKode = 'TICKET' . $ticketId . rand(1, 10);
        $qrImage = QrCode::format('svg')->size(300)->margin(2)->generate($barcodeKode);
        $fileName = $barcodeKode . '.svg';
        $path = 'barcode/' . $fileName;
        // karena file bukan dari luar (generate) , memindahkan nya tidak bisa dengan storeAs gunakan Storage:link
        Storage::disk('public')->put($path, $qrImage);

        $createData = TicketPayment::create([
            'ticket_id' => $ticketId,
            'barcode' => $path,
            'status' => 'process',
            'booked_date' => now(),
        ]);

        // update total price jika menggunakan promo
        if ($request->promo_id != Null) {
            $ticket = Ticket::find($ticketId);
            $promo = Promo::find($request->promo_id);
            if ($promo && $promo->type == 'percent') {
                $totalPrice = $ticket->total_price - ($ticket->total_price * $promo->discount / 100);
            } else {
                $totalPrice = $ticket->total_price - $promo->discount;
            }

            $ticket->update(['promo_id' => $request->promo_id, 'total_price' => $totalPrice]);
        }
        return response()->json(['message' => 'Berhasil membuat barcode pembayaran', 'data' => $createData]);
    }

    public function paymentPage($ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['promo', 'ticketPayment'])->first();
        return view('schedule.payment', compact('ticket'));
    }

    public function proofPayment($ticketId)
    {
        $updateData  = TicketPayment::where('ticket_id', $ticketId)->update([
            'paid_date' => now()
        ]);
        return redirect()->route('tickets.show', $ticketId);
    }
    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket, $ticketId)
    {
        $ticket = Ticket::where('id', $ticketId)->with(['schedule', 'schedule.cinema', 'schedule.movie', 'ticketPayment'])->first();
        return view('schedule.ticket-receipt', compact('ticket'));
    }

    public function exportPdf($ticketId)
    {
       // menentukan data yg akan dikirim ke blade pdf
       // bentuk data harus array tidak collection ->toArray()
       $ticket = Ticket::where('id',$ticketId)->with(['schedule','schedule.cinema','schedule.movie','ticketPayment'])->first()->toArray();
       // menentukan nama alias varibale yg akan digunakan di blade pdf
       view()->share('ticket',$ticket);
       // menentukan blade yg akan dicetak menjadi pdf dan compact data yg digunakan
       $pdf = Pdf::loadView('schedule.pdf',$ticket);
       //unduh pdf dengan nama file tertentu
       $fileName = 'TICKET'. $ticket['id'] .'.pdf';
       return $pdf->download($fileName);
    }

    public function chartData(){
        // ambil bulan sekarang
        $month = now()->format('m');
        $tickets = Ticket::whereHas('ticketpayment', function($q) use($month) {
            // WhereMonth : mencari berdasarkan bulan
            $q->WhereMonth('booked_date', $month)->where('paid_date', '<>', NULL);
        })->get()->groupBy(function($ticket){
            // hasil data berdasarkan bulan dan sudah dibayar, dikelompokkan (groupBy) berdasarkan tanggal pembelian untuk menghitung dihari itu berapa yg beli tiket
            return \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('Y-m-d');
        })->toArray();
        // dd($tickets);
        // ambil data key/index (tanggal ) untuk data label chartjs
        $lables = array_keys($tickets);
        // membuat array untuk menimpan dadata jumlah pemeblian tiap tanggal
        $data = [];
        foreach ($tickets as $ticket) {
            // simpan hasil perhitungan count() dari $ticket . $ticket berbentuk array data-data yg dibeli di tgl tertentu
            array_push($data, count($ticket));
        }
        return response()->json([
            'lables' => $lables,
            'data' => $data
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}
