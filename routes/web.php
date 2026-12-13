<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KlaimController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

/*
| Guest / Pengunjung (tanpa login)
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/barang/{laporan}', [LaporanController::class, 'show'])
    ->whereNumber('laporan')->name('laporan.show');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])
        ->middleware('throttle:5,1') // maks 5 percobaan login / menit
        ->name('login.store');
});

/*
| User (mahasiswa/staf) — wajib login
*/
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    Route::get('/lapor/{jenis}', [LaporanController::class, 'create'])
        ->whereIn('jenis', ['hilang', 'ditemukan'])->name('laporan.create');
    Route::post('/lapor', [LaporanController::class, 'store'])->name('laporan.store');

    Route::get('/laporan-saya', [LaporanController::class, 'saya'])->name('laporan.saya');
    Route::get('/laporan/{laporan}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{laporan}', [LaporanController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{laporan}/kembali', [LaporanController::class, 'tandaiKembali'])->name('laporan.kembali');
    Route::delete('/laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');

    Route::post('/barang/{laporan}/klaim', [KlaimController::class, 'store'])->name('klaim.store');
});

/*
| Admin — wajib login + role admin
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::patch('/laporan/{laporan}/setujui', [Admin\LaporanController::class, 'setujui'])->name('laporan.setujui');
    Route::patch('/laporan/{laporan}/status', [Admin\LaporanController::class, 'updateStatus'])->name('laporan.status');
    Route::delete('/laporan/{laporan}', [Admin\LaporanController::class, 'destroy'])->name('laporan.destroy');

    Route::patch('/klaim/{klaim}/setujui', [Admin\KlaimController::class, 'setujui'])->name('klaim.setujui');
    Route::patch('/klaim/{klaim}/tolak', [Admin\KlaimController::class, 'tolak'])->name('klaim.tolak');

    Route::get('/pengguna', [Admin\PenggunaController::class, 'index'])->name('pengguna.index');
    Route::delete('/pengguna/{pengguna}', [Admin\PenggunaController::class, 'destroy'])->name('pengguna.destroy');
});
