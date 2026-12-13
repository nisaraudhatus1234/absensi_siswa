<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KehadiranController;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Kehadiran;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $hadirHariIni = Kehadiran::where('tanggal', date('Y-m-d'))->where('status', 'Hadir')->count();
        $tidakHadirHariIni = Kehadiran::where('tanggal', date('Y-m-d'))->whereIn('status', ['Izin', 'Sakit', 'Alpa'])->count();
        return view('dashboard', compact('totalSiswa', 'totalKelas', 'hadirHariIni', 'tidakHadirHariIni'));
    })->name('dashboard');

    // Manajemen Kelas
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Manajemen Siswa
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // Pencatatan & Rekap Kehadiran + Export PDF
    Route::get('/kehadiran', [KehadiranController::class, 'index'])->name('kehadiran.index');
    Route::post('/kehadiran', [KehadiranController::class, 'store'])->name('kehadiran.store');
    Route::get('/rekap-kehadiran', [KehadiranController::class, 'rekap'])->name('kehadiran.rekap');
    Route::get('/rekap-kehadiran/pdf', [KehadiranController::class, 'exportPdf'])->name('kehadiran.pdf');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});