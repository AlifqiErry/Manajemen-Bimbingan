<?php

use App\Http\Controllers\Admin\RuanganController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BimbinganController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KetersediaanDosenController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SidangController;
use App\Http\Controllers\TugasAkhirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'landing'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [AuthController::class, 'profile'])->name('profile.edit');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Tugas Akhir
    Route::get('/tugas-akhir', [TugasAkhirController::class, 'index'])->name('tugas-akhir.index');
    Route::post('/tugas-akhir', [TugasAkhirController::class, 'store'])->middleware('role:mahasiswa')->name('tugas-akhir.store');
    Route::get('/tugas-akhir/{tugasAkhir}', [TugasAkhirController::class, 'show'])->name('tugas-akhir.show');
    Route::put('/tugas-akhir/{tugasAkhir}', [TugasAkhirController::class, 'update'])->middleware('role:mahasiswa')->name('tugas-akhir.update');
    Route::patch('/tugas-akhir/{tugasAkhir}/verifikasi', [TugasAkhirController::class, 'verifikasi'])->middleware('role:admin')->name('tugas-akhir.verifikasi');
    Route::patch('/tugas-akhir/{tugasAkhir}/acc-sidang', [TugasAkhirController::class, 'accSidang'])->middleware('role:dosen')->name('tugas-akhir.acc-sidang');
    Route::get('/tugas-akhir/{tugasAkhir}/proposal', [TugasAkhirController::class, 'downloadProposal'])->name('tugas-akhir.proposal');

    // Bimbingan & Logbook
    Route::get('/bimbingan', [BimbinganController::class, 'index'])->name('bimbingan.index');
    Route::get('/bimbingan/validasi', [BimbinganController::class, 'validasi'])->middleware('role:dosen')->name('bimbingan.validasi');
    Route::post('/bimbingan', [BimbinganController::class, 'store'])->middleware('role:mahasiswa')->name('bimbingan.store');
    Route::patch('/bimbingan/{bimbingan}/konfirmasi', [BimbinganController::class, 'konfirmasi'])->middleware('role:dosen')->name('bimbingan.konfirmasi');
    Route::patch('/bimbingan/{bimbingan}/hasil', [BimbinganController::class, 'catatHasil'])->middleware('role:dosen')->name('bimbingan.hasil');
    Route::get('/bimbingan/kartu/{tugasAkhir}', [BimbinganController::class, 'kartu'])->name('bimbingan.kartu');
    Route::get('/bimbingan/{bimbingan}/berkas/{jenis}', [BimbinganController::class, 'downloadBerkas'])->name('bimbingan.berkas');

    // Ketersediaan Waktu Dosen
    Route::get('/ketersediaan-dosen', [KetersediaanDosenController::class, 'index'])->name('ketersediaan.index');
    Route::post('/ketersediaan-dosen', [KetersediaanDosenController::class, 'store'])->middleware('role:dosen,admin')->name('ketersediaan.store');
    Route::patch('/ketersediaan-dosen/{ketersediaan}/toggle', [KetersediaanDosenController::class, 'toggleStatus'])->middleware('role:dosen,admin')->name('ketersediaan.toggle');
    Route::delete('/ketersediaan-dosen/{ketersediaan}', [KetersediaanDosenController::class, 'destroy'])->middleware('role:dosen,admin')->name('ketersediaan.destroy');

    // Sidang Akhir & Penjadwalan
    Route::get('/sidang', [SidangController::class, 'index'])->name('sidang.index');
    Route::get('/sidang/pendaftaran', [SidangController::class, 'pendaftaran'])->middleware('role:mahasiswa')->name('sidang.pendaftaran');
    Route::get('/sidang/penjadwalan', [SidangController::class, 'penjadwalan'])->middleware('role:admin')->name('sidang.penjadwalan');
    Route::get('/sidang/penilaian', [SidangController::class, 'penilaianIndex'])->middleware('role:dosen')->name('sidang.penilaian.index');
    Route::get('/sidang/{sidang}/penilaian', [SidangController::class, 'penilaianShow'])->middleware('role:dosen')->name('sidang.penilaian.show');
    Route::post('/sidang', [SidangController::class, 'store'])->middleware('role:mahasiswa')->name('sidang.store');
    Route::patch('/sidang/{sidang}/jadwalkan', [SidangController::class, 'jadwalkan'])->middleware('role:admin')->name('sidang.jadwalkan');
    Route::get('/sidang/cek-bentrok', [SidangController::class, 'cekBentrokJson'])->middleware('role:admin')->name('sidang.cek-bentrok');
    Route::post('/sidang/{sidang}/nilai', [SidangController::class, 'simpanNilai'])->middleware('role:dosen')->name('sidang.nilai');
    Route::patch('/sidang/{sidang}/finalisasi', [SidangController::class, 'finalisasi'])->middleware('role:admin,dosen')->name('sidang.finalisasi');
    Route::get('/sidang/{sidang}/berita-acara', [SidangController::class, 'beritaAcara'])->name('sidang.berita-acara');
    Route::get('/sidang/{sidang}/berkas/{jenis}', [SidangController::class, 'downloadBerkas'])->name('sidang.berkas');

    // Laporan & Ekspor PDF
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');

    // Admin Management
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/ruangans', [RuanganController::class, 'index'])->name('ruangans.index');
        Route::post('/ruangans', [RuanganController::class, 'store'])->name('ruangans.store');
        Route::put('/ruangans/{ruangan}', [RuanganController::class, 'update'])->name('ruangans.update');
        Route::delete('/ruangans/{ruangan}', [RuanganController::class, 'destroy'])->name('ruangans.destroy');
    });
});
