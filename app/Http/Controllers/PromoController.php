<?php

namespace App\Http\Controllers;

use App\Exports\PromoExport;
use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promos.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $kondisi = '';


        $request->validate([
            'kode_promo' => 'required',
            'type' => 'required|in:percent,rupiah',
            'jumlah' => 'required'
        ], [
            'kode_promo.required' => 'Kode-P Wajib diisi',
            'tipe_promo.required' => 'Tipe-P wajib diisi',
            'jumlah.required' => 'Jumlah-P wajib diiisi',

        ]);

        if ($request->type == 'percent' && $request->jumlah >= 101) {
            return redirect()->back()->with('failed', 'Percent tidak boleh lebih dari seratus');
        }
        if ($request->type == 'rupiah' && $request->jumlah <= 1000) {
            return redirect()->back()->with('failed', 'Rupiah Harus di atas 1000');
        }

        $createData = Promo::create([
            'promo_code' => $request->kode_promo,
            'type' => $request->type,
            'discount' => $request->jumlah,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil Memasukan Promo');
        } else {
            return redirect()->back()->with('failed', 'Gagal Memasukan Data!!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promos.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo, $id)
    {
        $request->validate([
            'kode_promo' => 'required',
            'type' => 'required',
            'jumlah' => 'required'
        ], [
            'kode_promo.required' => 'Kode-P Wajib diisi',
            'tipe_promo.required' => 'Tipe-P wajib diisi',
            'jumlah.required' => 'Jumlah-P wajib diiisi'
        ]);
        if ($request->type == 'percent' && $request->jumlah >= 101) {
            return redirect()->back()->with('failed', 'Percent tidak boleh lebih dari seratus');
        }
        if ($request->type == 'rupiah' && $request->jumlah <= 1000) {
            return redirect()->back()->with('failed', 'Rupiah Harus di atas 1000');
        }

        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->kode_promo,
            'type' => $request->type,
            'discount' => $request->jumlah,
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Berhasil MengupdateData Promo');
        } else {
            return redirect()->back()->with('failed', 'Gagal MengUpdate Data!!');
        }
    }

    public function updateActived($id)
    {
        $promo = Promo::find($id);
        if ($promo->actived == 1) {
            $updateDataa = Promo::where('id', $id)->update([
                'actived' => 0
            ]);
        } else {
            $updateDataa = Promo::where('id', $id)->update([
                'actived' => 1
            ]);
        }

        if ($updateDataa) {
            if ($promo->actived == 1) {
                return redirect()->route('staff.promos.index')->with('success', 'Berhasil Menon-Aktifkan Film!');
            } else {
                return redirect()->route('staff.promos.index')->with('success', 'Berhasil Meng Aktifkan Film!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function exportExcel()
    {
        $promos = Promo::all();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Promo::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus! coba lagi');
        }
    }

    public function recylebinindex()
    {
        $promos = Promo::onlyTrashed()->get();
        return view('staff.promos.recylebin', compact('promos'));
    }

    public function restore($id)
    {
        $promos = Promo::onlyTrashed()->find($id);
        $restore = $promos->restore();
        if ($restore) {
            return redirect()->back()->with('success', 'Berhasil Menambahkan Data kembali');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambahkan Data');
        }
    }

    public function destroypermanent($id)
    {
        $promos = Promo::onlyTrashed()->find($id);
        $deletepermanent = $promos->forceDelete();
        if ($deletepermanent) {
            return redirect()->back()->with('success', 'Berhasil Mehapus permanent');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function dataForDatatables (){
        $promos = Promo::query();
        return DataTables::of($promos)->addIndexColumn()
        ->addColumn('totaldiscount', function($data){
            if ($data->type == 'percent'){
                return $data->discount."%";
            }else{
                return 'Rp. '.number_format($data->discount,0,',','.');
            }
        })
        ->addColumn('statusBadge', function($data){
                if ($data->actived == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-secondary">Non-Aktif</span>';
                }
        })
        ->addColumn('buttons', function($data){
                $btnEdit = ' <a href="' . route('staff.promos.edit', $data->id) . '" class="btn btn-primary ms-3">Edit</a>';
                $btnHapus = '<form action="' . route('staff.promos.delete',$data->id) . '" method="post">' .
                    csrf_field() .
                    method_field('DELETE')
                    . '<button type="submit" class="btn btn-danger ms-3">Hapus</button>
                        </form>';
                $btnNonAktif = '';
                if ($data->actived == 1) {
                    $btnNonAktif = '
                        <form action="' . route('staff.promos.updateActived', $data->id) . '" method="post">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning ms-3">Non-Aktifkan Film</button>'
                        . '
                        </form>
';
                } else {
                    $btnNonAktif =
                        '<form action="'.route('staff.promos.updateActived',$data->id).'" method="post">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning ms-3">Aktifkan Film</button>'
                        .
                        '</form>';
                }
                return '<div class="d-flex justify-content-center">'.$btnEdit . $btnHapus . $btnNonAktif.'</div>';
        })
        ->rawColumns(['totaldiscount','statusBadge','buttons'])
        ->make(true);
    }

    public function export()
    {
        $fileName = 'data-promo.xlsx';
        return Excel::download(new PromoExport(), $fileName);
    }
}
