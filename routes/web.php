<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;


Route::get('/', function () {
    return view('home');
});

Route::get('/', function () {
    return view('index');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/produk', function () {
    return view('produk');
});

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Export CSV (protected by auth)
Route::get('/mahasiswa/export/csv', [ExportController::class, 'exportCsv'])->name('mahasiswa.export')->middleware('auth');

// CRUD mahasiswa magang (protected)
Route::resource('mahasiswa', MahasiswaController::class)->except(['show'])->middleware('auth');
