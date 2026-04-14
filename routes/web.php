<?php

use App\Http\Controllers\ShuController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KonfigurasiController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlafonKonsumsiController;
use App\Http\Controllers\PotonganKoperasiController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\StatusDanaSegarController;
use App\Http\Controllers\TransaksiKonsumsiController;
use App\Http\Controllers\UploadHarianController;
use App\Models\News;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $news = News::orderBy("created_at", "DESC")->limit(5)->get();
    // return view('welcome', compact("news"));
    return redirect("login");
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('shu', ShuController::class);
    Route::resource('users', UsersController::class);
    Route::resource('status-dana-segar', StatusDanaSegarController::class);
    Route::resource('potongan-koperasi', PotonganKoperasiController::class);
    Route::resource('plafon-konsumsi', PlafonKonsumsiController::class);
    Route::resource('transaksi-konsumsi', TransaksiKonsumsiController::class);
    Route::resource('barang', BarangController::class);
    Route::resource('simpanan', SimpananController::class);
    Route::resource('upload-harian', UploadHarianController::class);
    Route::resource('berita', NewsController::class);
    Route::resource('konfigurasi', KonfigurasiController::class);
    Route::get('faq', function () {
        return view("faq");
    })->name("faq");
});

Route::get("/anggota-management",function(){
    $data = json_decode(file_get_contents(storage_path('app/public/anggota_management.json')), true);
    return $data;
});
