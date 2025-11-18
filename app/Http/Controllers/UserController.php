<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $user = User::whereIn('role', ['staff', 'admin'])->get();
        return view('admin.staff.index', compact('user'));
    }
    public function create()
    {
        return view('admin.staff.create');
    }
    public function storeStaff(Request $request)
    {
        // (request $request) class yg digunakan untuk mengambil value request, form get/post
        // Validasi
        $request->validate([
            //'nama_input' => 'validasi'
            'namalengkap' => 'required|min:3',
            // email:dns -> memastikan email valid , @gmail, @smkwikrama dsb
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ], [
            // Custom Tulisan Error
            'namalengkap.required' => 'Nama depan tidak boleh kosong',
            'namalengkap.min' => 'Nama depan harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'email.unique' => 'Email Sudah di daftarkan',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
            // 'name_input' => 'Pesan'
        ]);

        // Proses kirim data
        $createUser = User::create([
            // .concat
            'name' => $request->namalengkap,
            'email' => $request->email,
            // Hash : enkripsi data agar yg tersimpan di db karkter acak , untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengan user, agar tdk mengakses admin/staff
            'role' => 'Staff'
        ]);

        // menentukan perpindahan halaman
        if ($createUser) {
            // redirect() : memindahakn halaman, route () : memanggil name route, with (): mengirimkan session data biasanya untuk notifikasi
            return redirect()->route('admin.staff.index')->with('ok', 'Berhasil membuat akun! Silahkan Login');
        } else {
            // back () : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal! Sialah coba lagi');
        }
    }

    public function store(Request $request)
    {
        // (request $request) class yg digunakan untuk mengambil value request, form get/post
        // Validasi
        $request->validate([
            //'nama_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            // email:dns -> memastikan email valid , @gmail, @smkwikrama dsb
            'email' => 'required|unique:users,email',
            'password' => 'required|min:8'
        ], [
            // Custom Tulisan Error
            'first_name.required' => 'Nama depan tidak boleh kosong',
            'first_name.min' => 'Nama depan harus diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang tidak boleh kosong',
            'last_name.min' => 'Nama belakang harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',

            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter'
            // 'name_input' => 'Pesan'
        ]);

        // Proses kirim data
        $createUser = User::create([
            // .concat
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            // Hash : enkripsi data agar yg tersimpan di db karkter acak , untuk menghindari kebocoran data password
            'password' => Hash::make($request->password),
            // role diisi langsung dengan user, agar tdk mengakses admin/staff
            'role' => 'user'
        ]);

        // menentukan perpindahan halaman
        if ($createUser) {
            // redirect() : memindahakn halaman, route () : memanggil name route, with (): mengirimkan session data biasanya untuk notifikasi
            return redirect()->route('login')->with('ok', 'Berhasil membuat akun! Silahkan Login');
        } else {
            // back () : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal! Sialah coba lagi');
        }
    }

    public function edit($id)
    {
        //($id) : mengambil data {id} routenya
        $user = User::find($id);
        return view('admin.staff.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user, $id)
    {
        $request->validate([
            'namalengkap' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'nullable|min:8'

        ], [
            'namalengkap.required' => 'Nama harus di isi',
            'namalengkap.min' => 'Nama harus diisi minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'password.min' => 'Password Harus 8 karakter'
        ]);

        // kirim data
        $updateData = User::where('id', $id)->update([
            'name' => $request->namalengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        // Perpindahan halaman
        if ($updateData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal merubah data coba ulang lagi');
        }
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],
            [
                'email.required' => 'Email wajib di isi',
                'password.required' => 'Password wajib di isi'
            ]
        );
        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            // redirect() : memindahakn halaman, route () : memanggil name route, with (): mengirimkan session data biasanya untuk notifikasi
            // kalau admin ke dashboard, selain itu home
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('Success', 'Berhasil Berhasil login');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashbord')->with('login', 'Berhasil Login');
            } else {
                return redirect()->route('home')->with('Success', 'Berhasil Berhasil login');
            }
        } else {
            // back () : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal login! Sialah coba lagi');
        }
    }

    public function logout()
    {
        // menghapus sesi login
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil logout! Silahkan Login Kemabli untuk akses lengkap');
    }

    public function destroy($id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus! coba lagi');
        }
    }

    public function recylebinindex()
    {
        $users = User::onlyTrashed()->get();
        return view('admin.staff.recylebin', compact('users'));
    }

    public function restore($id)
    {
        // sebelum dicari , difilter dulu diakses hanya yg sudah di hapus
        $user = User::onlyTrashed()->find($id);
        // restore:
        $restore = $user->restore();
        if ($restore) {
            return redirect()->back()->with('success', 'Berhasil Menambahkan Data kembali');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambahkan Data');
        }
    }

    public function destroypermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $deletepermanent = $user->forceDelete();
        if ($deletepermanent) {
            return redirect()->back()->with('success', 'Berhasil Mehapus permanent');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function dataForDataTables (){

        $staff = User::query()->whereIn('role', ['admin','staff']);
        return DataTables::of($staff)->addIndexColumn()
        ->addColumn('statusBadge', function($data){
            if($data->role == 'admin'){
                return '<span class="badge badge-success">Admin</span>';
            }else{
                return '<span class="badge badge-warning">Staff</span>';
            }
        })
        ->addColumn('buttons' , function($data){
            $btnEdit = '<a href="'.Route('admin.staff.edit', $data->id) .'" class="btn btn-primary">Edit</a>';
            $btnHapus = '
                        <form action="'.Route('admin.staff.delete', $data->id).'" method="POST">'.
                            csrf_field().
                            method_field('DELETE').'
                            <button type="submit" href="" class="btn btn-danger ms-2">Hapus</button>
                        </form>
            ';
            return '<div class="d-flex justify-content-center">'. $btnEdit . $btnHapus.'</div>';
        })
    ->rawColumns(['statusBadge','buttons'])
    ->make(true);
    }

    public function export()
    {
        $fileName = 'data-user.xlsx';
        return Excel::download(new UserExport(), $fileName);
    }
}
