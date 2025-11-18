<?php

namespace App\Http\Controllers;

use App\Exports\CinemaExport;
use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDO;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // mengambil data dari model
        // all() -> mengambil semua data di model Cinemas/table cinemas
        $cinemas = Cinema::all();
        // mengirim data ke blade -> compact ('namavariable')
        return view('admin.cinema.index', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('nama relasi', function($q){...}: argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi) optional)
        $schedules = Schedule::where('cinema_id', $cinema_id)->with(['cinema', 'movie'])->whereHas('movie', function ($q) {
            $q->where('actived', operator: 1);
        })->get();
        $scheduleshour =  $schedules[0]['cinema']['location'] ?? '';
        if ($scheduleshour) {
            return view('schedule.cinemas-schedules', compact('schedules'))->with('success','berhasil masuk');
        }else{
            return redirect()->back()->with('failed','Film TIdak ada');
        }
    }

    public function listCinema()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter'
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);

        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //($id) : mengambil data {id} routenya
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ], [
            'name.required' => 'Nama Bioskop harus di isi',
            'name.min' => 'Nama Bioskop harus diisi minimal 3 karakter',
            'location.required' => 'Lokasi Bioskop harus diisi',
            'location.min' => 'Lokasi Bioskop harus diisi minimal 10 karakter'
        ]);

        // kirim data
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        // Perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal merubah data coba ulang lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus! coba lagi');
        }
    }

    public function recylebinindex()
    {
        $cinemas = Cinema::onlyTrashed()->get();
        return view('admin.cinema.recylebin', compact('cinemas'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $restore = $cinema->restore();
        if ($restore) {
            return redirect()->back()->with('success', 'Berhasil Menambahkan Data kembali');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambahkan Data');
        }
    }

    public function destroypermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $deletepermanent = $cinema->forceDelete();
        if ($deletepermanent) {
            return redirect()->back()->with('success', 'Berhasil Mehapus permanent');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function dataForDataTables()
    {
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)->addIndexColumn()
            ->addColumn('buttons', function ($data) {
                $btnEdit = '
            <a href="' . Route('admin.cinemas.edit', $data->id) . '" class="btn btn-primary">Edit</a>
            ';
                $btnHapus = '
                        <form action="' . Route('admin.cinemas.delete', $data->id) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') . '
                            <button type="submit" href="" class="btn btn-danger ms-2">Hapus</button>
                        </form>
            ';
                return '<div class="d-flex justify-content-center">' . $btnEdit . $btnHapus . '</div>';
            })
            ->rawColumns(['buttons'])
            ->make(true);
    }

    public function export()
    {
        $fileName = 'data-cinema.xlsx';
        return Excel::download(new CinemaExport, $fileName);
    }
}
