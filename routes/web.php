<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\BukusController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

Route::resource('produk', ProdukController::class)
    ->except(['show']);
/*
|--------------------------------------------------------------------------
| LATIHAN ROUTE DASAR
|--------------------------------------------------------------------------
*/

Route::get('/mahasiswa/{id}', function ($id) {
    return "Anda sedang melihat data mahasiswa dengan ID: ".$id;
});

Route::get('/salam/{nama?}', function ($nama = 'Pengunjung') {
    return "Halo ".$nama."!";
});

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/

Route::get('/mhs', [MahasiswaController::class,'index']);
Route::get('/mahs/{nim}', [MahasiswaController::class,'show']);
Route::get('/data-mhs', [MahasiswaController::class,'data']);

/*
|--------------------------------------------------------------------------
| BUKU LATIHAN
|--------------------------------------------------------------------------
*/

Route::get('/book', [BukuController::class,'index']);
Route::get('/book/detail/{id}', [BukuController::class,'detail']);
Route::get('/book/kategori/{genre}', [BukuController::class,'kategori']);

/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

// Semua orang boleh melihat produk
Route::get('/produk', [ProdukController::class,'index'])
    ->name('produk.index');

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login',[AuthController::class,'showLoginForm'])
    ->name('login');

Route::post('/login',[AuthController::class,'authenticate']);

Route::post('/logout',[AuthController::class,'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Membuat pesanan
    Route::get('/pesanan',[PesananController::class,'index'])
        ->name('pesanan.index');

    Route::get('/pesanan/create',[PesananController::class,'create'])
        ->name('pesanan.create');

    Route::post('/pesanan',[PesananController::class,'store'])
        ->name('pesanan.store');

});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])->group(function () {

    // CRUD Produk
    Route::get('/produk/create',[ProdukController::class,'create'])
        ->name('produk.create');

    Route::post('/produk',[ProdukController::class,'store'])
        ->name('produk.store');

    Route::get('/produk/{id}/edit',[ProdukController::class,'edit'])
        ->name('produk.edit');

    Route::put('/produk/{id}',[ProdukController::class,'update'])
        ->name('produk.update');

    Route::delete('/produk/{id}',[ProdukController::class,'destroy'])
        ->name('produk.destroy');

    // Cetak PDF
    Route::get('/produk/cetak-pdf',[ProdukController::class,'cetakPdf'])
        ->name('produk.pdf');

    // Manajemen Pesanan
    Route::get('/admin/pesanan',[PesananController::class,'adminIndex'])
        ->name('admin.pesanan');

    Route::put('/admin/pesanan/{id}',
        [PesananController::class,'updateStatus'])
        ->name('admin.pesanan.update');

});

/*
|--------------------------------------------------------------------------
| TENTANG
|--------------------------------------------------------------------------
*/



/*
|--------------------------------------------------------------------------
| KATALOG BUKU
|--------------------------------------------------------------------------
*/

Route::get('/bukus',[BukusController::class,'index'])
    ->name('bukus.index');

Route::middleware(['auth','role:pustakawan'])->group(function(){

    Route::get('/bukus/create',[BukusController::class,'create'])
        ->name('bukus.create');

    Route::post('/bukus',[BukusController::class,'store'])
        ->name('bukus.store');

    Route::get('/bukus/{id}/edit',[BukusController::class,'edit'])
        ->name('bukus.edit');

    Route::put('/bukus/{id}',[BukusController::class,'update'])
        ->name('bukus.update');

    Route::delete('/bukus/{id}',[BukusController::class,'destroy'])
        ->name('bukus.destroy');

});