<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\IklanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TukarTambahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/products', [FrontendController::class, 'index'])->name('products.index');
Route::get('/products/{produk}/beli', [FrontendController::class, 'buy'])
    ->middleware('auth')
    ->name('products.buy');
Route::get('/products/{produk}', [FrontendController::class, 'show'])->name('products.show');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('tukartambah', TukarTambahController::class)->only(['index', 'store']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/tukar-tambah', [TukarTambahController::class, 'adminIndex'])->name('admin.tukartambah.index');
    Route::patch('/admin/tukar-tambah/{tukarTambah}/status', [TukarTambahController::class, 'updateStatus'])->name('admin.tukartambah.status');
    Route::delete('/admin/tukar-tambah/{tukarTambah}', [TukarTambahController::class, 'destroy'])->name('admin.tukartambah.destroy');
    Route::resource('admin', adminController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('iklan', IklanController::class);
    Route::resource('produk', ProdukController::class);
});

Route::resource('frontend', FrontendController::class);
