<?php

namespace App\Http\Controllers;

use App\Exports\ScheduleExport;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        // with(): mengambil data detail dari relasi, tidak hanya idnya
        // isi didalam with diambil dari nama fungsi relasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // validasi item array (.) validsasi index ke berapa pun (*)
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'Bioskop harus dipilih',
            'movie_id.required' => 'Movie harus dipilih',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit',
        ]);
        // pengecekan data berdasarkan cinema_id dan movie_id lalu ambil hours nya
        // value('hours') " hanya mengambil hours, ga perlu data lain
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        // jika data blm ada $hours akan NUll, agar tetap array gunakan ternary
        // jika $hours ada isinya ambil, kalau NULL buat array kosong
        $hourseBefore = $hours ?? [];
        /// gabungkan hours sebelumnya dengan yang baru ditambahkan
        $mergeHours = array_merge($hourseBefore, $request->hours);
        // hilangkan jam yang duplikat, gunakan array ini untuk database
        $newHours = array_unique($mergeHours);
        // updateOrCreate() : jika cineema_id dan movie_id uda ada di schedule (UPDATE) kalau gaada (CREATE)

        $createData = Schedule::updateOrCreate([
            // mencari data
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            // update ini
            'price' => $request->price,
            'hours' => $newHours
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi minimal satu data',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => array_unique($request->hours),
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengupdate data');
        } else {
            return redirect()->back()->with('error', 'Gagal update data');
        };
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        $deleteData = Schedule::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('Succes', 'Berhasil mengahapus data');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function recylebinindex()
    {
        $schedules = Schedule::onlyTrashed()->with(['cinema', 'movie'])->get();
        return view('staff.schedule.recylebin', compact('schedules'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $restore = $schedule->restore();
        if ($restore) {
            return redirect()->back()->with('success', 'Berhasil Menambahkan Data kembali');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambahkan Data');
        }
    }

    public function destroypermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        $deletepermanent = $schedule->forceDelete();
        if ($deletepermanent) {
            return redirect()->back()->with('success', 'Berhasil Mehapus permanent');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function dataForDataTables()
    {
        $schedules = Schedule::query()->with(['cinema', 'movie']);
        return DataTables::of($schedules)->addIndexColumn()
            ->addColumn('nameCinema', function ($data) {
                return $data->cinema->name;
            })
            ->addColumn('titleMovie', function ($data) {
                return $data->movie->title;

            })
            ->addColumn('price', function ($data) {
                return 'Rp. ' . number_format($data->price, 0, ',', '.');
            })
            ->addColumn('hours', function ($data) {
                $tampungan = '';
                foreach ($data->hours as $hours) {

                    $tampungan .=  '<li>' . $hours . '</li>';
                }
                    return '<ul>' . $tampungan . '</ul>';

            })
            ->addColumn('buttons', function ($data) {
                $btnEdit = '<a href="' . Route('staff.schedules.edit', $data->id) . '" class="btn btn-primary">Edit</a>';
                $btnHapus = '<form action="' . route('staff.schedules.delete', $data->id) . '" method="post">' .
                    csrf_field() .
                    method_field('DELETE')
                    . '<button type="submit" class="btn btn-danger ms-3">Hapus</button>
                        </form>';
                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnHapus . '</div>';
            })
            ->rawColumns(['nameCinema', 'titleMovie', 'price', 'hours', 'buttons'])
            ->make(true);
    }

    public function export()
    {
        $fileName = 'data-schedule.xlsx';
        return Excel::download(new ScheduleExport(), $fileName);
    }
}
