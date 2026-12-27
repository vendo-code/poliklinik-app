<?php

use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\ProfilePasswordController;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('dokter.dashboard'),
            'pasien' => redirect()->route('pasien.dashboard'),
            default => view('welcome'),
        };
    }

    return view('welcome');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Profile & Ganti Password untuk semua role yang sudah login (admin, dokter, pasien)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfilePasswordController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/password', [ProfilePasswordController::class, 'edit'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfilePasswordController::class, 'update'])->name('profile.password.update');
});


// Route Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalPoli = Poli::count();
        $totalDokter = User::where('role', 'dokter')->count();
        $totalPasien = User::where('role', 'pasien')->count();
        $totalObat = Obat::count();

        return view('admin.dashboard', compact('totalPoli', 'totalDokter', 'totalPasien', 'totalObat'));
    })->name('dashboard');

    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokters', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);

    // Export Excel & PDF (Data Dokter, Data Pasien, Data Obat)
    Route::get('/export/dokter/excel', [ExportController::class, 'dokterExcel'])->name('export.dokter.excel');
    Route::get('/export/dokter/pdf', [ExportController::class, 'dokterPdf'])->name('export.dokter.pdf');
    Route::get('/export/pasien/excel', [ExportController::class, 'pasienExcel'])->name('export.pasien.excel');
    Route::get('/export/pasien/pdf', [ExportController::class, 'pasienPdf'])->name('export.pasien.pdf');
    Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])->name('export.obat.excel');
    Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])->name('export.obat.pdf');
});

// Route Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);
    Route::resource('periksa-pasien', PeriksaPasienController::class);
    Route::get('/riwayat-pasien', [PeriksaPasienController::class, 'riwayat'])->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [PeriksaPasienController::class, 'showRiwayat'])->name('riwayat-pasien.show');
    Route::delete('/riwayat-pasien/{id}', [PeriksaPasienController::class, 'destroyRiwayat'])->name('riwayat-pasien.destroy');
});

// Route Pasien
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('dashboard');

    Route::get('/daftar-poli', [PoliController::class, 'index'])->name('daftar-poli.index');
    Route::post('/daftar-poli', [PoliController::class, 'store'])->name('daftar-poli.store');
    Route::get('/riwayat-poli', [PoliController::class, 'riwayat'])->name('riwayat.index');
    Route::get('/riwayat-poli/{id}', [PoliController::class, 'detailRiwayat'])->name('riwayat.show');
});
