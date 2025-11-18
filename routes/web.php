<?php

use App\Http\Controllers\CinemaController;

use App\Http\Controllers\MovieController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Models\Ticket;
use App\Models\TicketPayment;
use Illuminate\Support\Facades\Route;



Route::get('/', [MovieController::class, 'home'])->name('home');
// tidak memerlukan data : route - view
// memerlukan data : route - controller - model - controller - view
Route::get('/movies/all', [MovieController::class, 'homeAllMovie'])->name('home.movies.all');

Route::get('/cinemas/list', [CinemaController::class,'listCinema'])->name('cinemas.list');
Route::get('/cinemas/{cinema_id}/schedules', [CinemaController::class,'cinemaSchedules'])->name('cinemas.schedules');

Route::middleware('isUser')->group(function () {
    Route::get('/schedules/{movie_id}', [MovieController::class, 'movieSchedules'])->name('schedules.detail');
    Route::get('/schedules/{scheduleId}/hours/{hourId}/show-seats', [TicketController::class, 'showSeats'])->name('schedules.show_seats');
    Route::prefix('/tickets')->name('tickets.')->group(function(){
        Route::get('/',[TicketController::class,'index'])->name('index');
        Route::post('/', [TicketController::class,'store'])->name('store');
        Route::get('/{ticketId}/order',[TicketController::class,'ticketOrder'])->name('order');
        Route::post('/{ticketId}/barcode', [TicketController::class,'createBarcode'])->name('barcode');
        Route::get('/{ticketId}/payment', [TicketController::class,'paymentPage'])->name('payment');
        Route::patch('/{ticketId}/payment/proof', [TicketController::class,'proofPayment'])->name('payment.proof');
        Route::get('/{ticketId}/show',[TicketController::class,'show'])->name('show');
        Route::get('/{ticketId}/pdf',[TicketController::class,'exportPdf'])->name('export.pdf');
    });
});


Route::get('/singup', function () {
    return view('signup');
})->name('signup')->middleware('isGuest');

Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('isGuest');

// http method
// 1. Get : menampilkan halaman/mengambil data
// 2. post : menambahkan data
// 3. patch/put : mengubah data
// 4. delete : menghapus data

Route::post('/signup', [UserController::class, 'store'])->name('signup.store')->middleware('isGuest');
Route::post('/login', [UserController::class, 'login'])->name('login.auth')->middleware('isGuest');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Prefix : Awalan, semua route yang ada di group prefix tersebut akan diawali dengan /admin untuk url nya dan pemanggilan href nya akan diawal dengan (admin.) sesuai name
// prefix digunakan ketika path akan digunakan berkali-kali(dibeberapa route ) untuk mempersingkat penulisannya pake prefix
//tanpa prefix
// Route :: get ('/admin/dashboard'.....)->name('admin.dashboard')
// Route :: get ('/admin/cinemas'.....)->name('admin.cinemas')
// dengan prefix
// Route::prefix('/admin')->name('admin.')->group(function(){
//     Route::get('/dashboard' ,function(){return view('admin.dashboard');})->name('dashbboard');
//     Route::get('/cinemas' ,function(){return view('admin.cinemas');})->name('cinemas');
// });

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/tickets/chart',[TicketController::class,'chartData'])->name('tickets.chart');
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::prefix('/cinimas')->name('cinemas.')->group(function () {
        Route::get('/', [CinemaController::class, 'index'])->name('index');
        Route::get('/create', [CinemaController::class, 'create'])->name('create');
        Route::post('/store', [CinemaController::class, 'store'])->name('store');
        // {id} : parameter placeholder, digunakan untuk mengirim data ke controller
        // digunakan untuk mencari spesifikasi data
        // {id} : id, karena bagia uniknya (pk) ada di id
        Route::get('/edit/{id}', [CinemaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CinemaController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CinemaController::class, 'destroy'])->name('delete');
        Route::get('/recyclebin', [CinemaController::class, 'recylebinindex'])->name('recyclebin');
        Route::patch('/restore/{id}', [CinemaController::class, 'restore'])->name('restore');
        Route::delete('/destroypermanent/{id}', [CinemaController::class, 'destroypermanent'])->name('deletepermanent');
        Route::get('/export', [CinemaController::class, 'export'])->name('export');
        Route::get('/datatables', [CinemaController::class, 'dataForDataTables'])->name('datatables');
    });
    Route::prefix('/staff')->name('staff.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'storeStaff'])->name('storeStaff');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/recyclebin', [UserController::class, 'recylebinindex'])->name('recyclebin');
        Route::get('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::get('/destroypermanent/{id}', [UserController::class, 'destroypermanent'])->name('deletepermanent');
        Route::get('/datatables', [UserController::class, 'dataForDataTables'])->name('datatables');
    });
    Route::prefix('/movie')->name('movies.')->group(function () {
        Route::get('/chart', [MovieController::class,'dataChart'])->name('chart');
        Route::get('/', [MovieController::class, 'index'])->name('index');
        Route::get('/create', [MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::patch('/patch/{id}', [MovieController::class, 'updateActived'])->name("updateActived");
        Route::delete('/destroy/{id}', [MovieController::class, 'destroy'])->name('destroy');
        Route::get('/recyclebin', [MovieController::class, 'recylebinindex'])->name('recyclebin');
        Route::get('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::get('/destroypermanent/{id}', [MovieController::class, 'destroypermanent'])->name('deletepermanent');
        Route::get('/export', [MovieController::class, 'export'])->name('export');
        Route::get('/datatables', [MovieController::class, 'dataForDatatables'])->name('datatables');
    });
});

// akses petugas
Route::middleware('isStaff')->prefix('/staff')->name('staff.')->group(function () {
    Route::get('/', function () {
        return view('staff.dashboard');
    })->name('dashbord');
    // promo
    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::patch('/patch/{id}', [PromoController::class, 'updateActived'])->name("updateActived");
        Route::delete('/destroy/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/recyclebin', [PromoController::class, 'recylebinindex'])->name('recyclebin');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/destroypermanent/{id}', [PromoController::class, 'destroypermanent'])->name('deletepermanent');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        Route::get('/datatables', [PromoController::class, 'dataForDatatables'])->name('datatables');
    });
    Route::prefix('/schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        // PUT : memungkikan perubahan semua data,
        // PATCH : perubahan hanya pada beberapa data.
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ScheduleController::class, 'destroy'])->name('delete');
        Route::get('/export', [ScheduleController::class, 'export'])->name('export');
        Route::get('/recyclebin', [ScheduleController::class, 'recylebinindex'])->name('recyclebin');
        Route::patch('/restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::get('/datatables', [ScheduleController::class, 'dataForDatatables'])->name('datatables');
        Route::delete('/destroypermanent/{id}', [ScheduleController::class, 'destroypermanent'])->name('deletepermanent');
    });
});
