<?php

namespace App\Http\Controllers;

use App\Exports\MovieExport;
use App\Models\Movie;
use \Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    {
        // format pencarian data : where ('column','operator','value')
        // jika operator ==/= operator bisa TIDAK DITULIS
        // operator yang digunakan : < kurang dari | > lebih Dari | <> tidak sama dengan
        // format mengurutkan data : orderBy('column','DESC/ASC')-> DESC z-a/9-0, ASC a-z/0-9
        // get () :  mengambil seluruh data HASIL FILTER
        // limit (angka) : mengambil data dengan jumlah tertentu
        // first() : mengambil satu data
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovie(Request $request)
    {
        // ambil data dari input name="search_movie"
        $title = $request->search_movie;
        // kalau search_movie ngga kosong , cari data
        if ($title != "") {
            // LIKE itu adalah perintah bawaan dari SQL
            // operator LIKE : mencari data yang miripp/mengandung kata tertentu
            // % digunakan untuk mengaktifkan LIKE
            // %kata: Mencari kata belakang
            // kata%: Mencarai kata depan
            // %kata%: Mencari kata depan , tengah , belakang
            $movies = Movie::where('title', 'LIKE', '%' . $title . '%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        } else {
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('movies', compact('movies'));
    }
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required|min:3',
            'director' => 'required|min:6',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yang boleh diupload
            'poster' => 'required|image|mimes:jpeg,jpg,png,svg,png,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Title wajib diisi',
            'duration.required' => 'Duration wajib diisi',
            'genre.required' => 'Genre Wajib diisi',
            'genre.min' => 'Genre Wajib 3 karakter',
            'director.required' => 'Director harus diisi',
            'age_rating.required' => 'Age harus wajib harus di isi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster' => 'Poster wajib diisi',
            'poster.mimes' => 'Poster File harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description.required' => 'Sinopsis wajib diisi',
            'description.min' => 'Sinopsis harus 15 karakter',
        ]);

        // $requst->file('name_input') :: ambile file yang diupload
        $gambar = $request->file('poster');
        // buat nama baru, nama acak untuk membedakan tiap file. akan menjadi : abcde-poster.jpg
        // getClientOriginalExtension() : ambil extensi file
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        //storeAs(): menyimpan file. format storeAs('namafolder',namafile, 'visibility')
        // hasil storeAs() berupa alamat file, visibility : public/private
        $path = $gambar->storeAs("poster", $namaGambar, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'description' => $request->description,
            'age_rating' => $request->age_rating,
            'director' => $request->director,
            // yg disimpan di db lokasi file yang dari storeAs() -> $path
            'poster' => $path,
            'actived' => 1
        ]);

        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil tambah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function movieSchedules($movie_id, Request $request)
    {
        // Request $request : mengambil data dari form atua href="?"
        $sortPrice = $request['sort-price'];
        if ($sortPrice) {
            // karena mau mengurutkan berdasarkan price yang ada di shcedules, maka sorting (orderBY) disimpan di relasi with schedules
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($sortPrice) {
                // $q : mewakilkan model Schedule
                // 'Schedules' => function ($q){...} : melakukan filter/menjalankan eloquent didalam relasi
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        } else {
            // mengambil relasi didalam relasi
            // relasi cinema ada di schedule -> schedules.cinema (.)
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
            // first(): karna 1 data film, diambilnya satu
        }
        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            // whereHas('namarelasi') : meganmbil data utama hanya jika memiliki relasi ini
            // whereHas('namarelasi', function($q){...}) : mengambil data utama hanya jika memiliki relasi ini dan data pada relasinya memiliki kriteria tertentu
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->whereHas('schedules', function ($q) use ($searchCinema) {
                // ambil data movie yang memiliki data schedules dan data schedules bagian id nya sesuai dengan $searchCinema
                // 'cinema_id' yang dimaksud disini cinema_id yang dimiliki mode Schedule, karna $q mewakilkan model Schedule
                $q->where('cinema_id', $searchCinema);
            })->first();
        }
        $sortAlfabet = $request['sort-alfabet'];
        if ($sortAlfabet == 'ASC') {
            // Ambil Colecction, collection : hasil dari get,frist,all
            // $movie->schedules mengacu ke data relasi schedules
            // sortBy: Mengurutkan collection, orderBy: mengurutkan query eloquent
            $movie->schedules = $movie->schedules->sortBy(function ($schedule) {
                return $schedule->cinema->name; //mengurutkan berdasarkan name dari rleasi cinema, dataa yang dikembalikan yang sudah diurutkan ASC dari name di cinema
            })->values();
        } elseif ($sortAlfabet == 'DESC') {
            // kalau sortAlfabet bukan ASC< berarti DESC, gunakan sortByDesc(untuk mengurutkan secara DESC)
            $movie->schedules = $movie->schedules->sortByDesc(function ($schedule) {
                return $schedule->cinema->name;
            })->values();
            // Value(): Ambil ulang data dari collection
        }

        $searchCinema = $request['search-cinema'];
        if ($searchCinema) {
            // filter collection , ambil relasi schedules hanya yg cinema)id nya sesuai dengan search-cinema
            $movie->schedules = $movie->schedules->where('cinema_id', $searchCinema)->values();
        }

        // list untuk dropdown bioskop , data murni yang tidak terfilter/sort apapun
        $listCinema = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();

        return view('schedule.detail-film', compact('movie', 'listCinema'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required|min:3',
            'director' => 'required|min:6',
            'age_rating' => 'required|numeric',
            // mimes => jenis file yang boleh diupload
            'poster' => '|image|mimes:jpeg,jpg,png,svg,png,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Title wajib diisi',
            'duration.required' => 'Duration wajib diisi',
            'genre.required' => 'Genre Wajib diisi',
            'genre.min' => 'Genre Wajib 3 karakter',
            'director.required' => 'Director harus diisi',
            'age_rating.required' => 'Age harus wajib harus di isi',
            'age_rating.numeric' => 'Usia minimal harus diisi dengan angka',
            'poster.mimes' => 'Poster File harus berupa JPG/JPEG/SVG/PNG/WEBP',
            'description.required' => 'Sinopsis wajib diisi',
            'description.min' => 'Sinopsis harus 15 karakter',
        ]);
        // data sebelumnya
        $movie = Movie::find($id);
        // jika ada file poster baru
        if ($request->file('poster')) {
            $fileSebelumnya = storage_path("app/public/" . $movie['poster']);
            // file_exists(): ceke apakah di file ada di storage/app/public/poster/nama.jpg
            if (file_exists($fileSebelumnya)) {
                // unlink() : hapus
                unlink($fileSebelumnya);
            }
            // $requst->file('name_input') :: ambile file yang diupload
            $gambar = $request->file('poster');
            // buat nama baru, nama acak untuk membedakan tiap file. akan menjadi : abcde-poster.jpg
            // getClientOriginalExtension() : ambil extensi file
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            //storeAs(): menyimpan file. format storeAs('namafolder',namafile, 'visibility')
            // hasil storeAs() berupa alamat file, visibility : public/private
            $path = $gambar->storeAs("poster", $namaGambar, "public");
        }



        $updateData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'description' => $request->description,
            'age_rating' => $request->age_rating,
            'director' => $request->director,
            // yg disimpan di db lokasi file yang dari storeAs() -> $path
            'poster' => $path ?? $movie['poster'],
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil edit data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function updateActived($id)
    {
        $movie = Movie::find($id);
        if ($movie->actived == 1) {
            $updateDataa = Movie::where('id', $id)->update([
                'actived' => 0
            ]);
        } else {
            $updateDataa = Movie::where('id', $id)->update([
                'actived' => 1
            ]);
        }

        if ($updateDataa) {
            if ($movie->actived == 1) {
                return redirect()->route('admin.movies.index')->with('success', 'Berhasil Menon-Aktifkan Film!');
            } else {
                return redirect()->route('admin.movies.index')->with('success', 'Berhasil Meng Aktifkan Film!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Movie::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } else {
            return redirect()->back()->with('failed', 'Gagal Menghapus! coba lagi');
        }
    }

    public function recylebinindex()
    {
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movie.recylebin', compact('movies'));
    }

    public function restore($id)
    {
        $movies = Movie::onlyTrashed()->find($id);
        $restore = $movies->restore();
        if ($restore) {
            return redirect()->back()->with('success', 'Berhasil Menambahkan Data kembali');
        } else {
            return redirect()->back()->with('failed', 'Gagal menambahkan Data');
        }
    }

    public function destroypermanent($id)
    {
        $movies = Movie::onlyTrashed()->find($id);
        $deletepermanent = $movies->forceDelete();
        if ($deletepermanent) {
            return redirect()->back()->with('success', 'Berhasil Mehapus permanent');
        } else {
            return redirect()->back()->with('failed', 'Gagal menghapus data');
        }
    }

    public function dataForDatatables()
    {
        // siapkan query eloquent dari model movie
        $movies = Movie::query();
        // DataTables::of($movies) : menyiapkan data untuk Datatables, data diambil dari $movies
        return DataTables::of($movies)->addIndexColumn() // Memberikan nomor 1,2,dst di column table
            // addColumn(): menambahkan data selain dari table movies, digunakan untuk button aksi dan data yang perlu di manipulasi
            ->addColumn('imgPoster', function ($data) {
                $urlImage = asset('storage') . "/" . $data->poster;
                // menambahkan data baru bernama imgPopster dengan hasil tag img yang linknya uda nyambung ke storage"' untuk kontent ke variable
                return '<img src="' . $urlImage . '" width=50>';
            })
            ->addColumn('activedBadge', function ($data) {
                // membuat data activedBadge yang akan mengembalikan badge warna sesuai status
                if ($data->actived == 1) {
                    return '<span class="badge bg-success">Aktif</span>';
                } else {
                    return '<span class="badge bg-secondary">Non-Aktif</span>';
                }
            })
            ->addColumn('buttons', function ($data) {
                $json = e(json_encode($data));
                $btnDetail = '    <button type="submit" class="btn btn-secondary"
                            onclick="showModal(' . $json . ')">Detail</button>';
                $btnEdit = ' <a href="' . route('admin.movies.edit', $data->id) . '" class="btn btn-primary ms-3">Edit</a>';
                $btnHapus = '<form action="' . route('admin.movies.destroy',$data->id) . '" method="post">' .
                    csrf_field() .
                    method_field('DELETE')
                    . '<button type="submit" class="btn btn-danger ms-3">Hapus</button>
                        </form>';
                $btnNonAktif = '';
                if ($data->actived == 1) {
                    $btnNonAktif = '
                                        <form action="' . route('admin.movies.updateActived', $data->id) . '" method="post">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning ms-3">Non-Aktifkan Film</button>'
                        . '
                        </form>
';
                } else {
                    $btnNonAktif =
                        '<form action="' . route('admin.movies.updateActived',$data->id) . '" method="post">' .
                        csrf_field() .
                        method_field('PATCH') .
                        '<button type="submit" class="btn btn-warning ms-3">Aktifkan Film</button>'
                        .
                        '</form>';
                }
                return '<div class="d-flex justify-content-center">'.$btnDetail. $btnEdit . $btnHapus . $btnNonAktif.'</div>';
            })
            // rawColumns([]) : mendaftarkan column yang dibuat di addColumn
            ->rawColumns(['imgPoster','activedBadge','buttons'])
            ->make(true);//mgengubah q2uery menjadi JSON (format yang bisa dibaca datatables)
    }

    public function dataChart(){
        $moviesActive = Movie::where( 'actived', 1)->count();
        $moviesNonActive = Movie::where('actived', 0)->count();
        $labels = ['Film Aktif', 'Film Non-Aktif'];
        $data = [$moviesActive,$moviesNonActive];

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }

    public function export()
    {
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }
}
