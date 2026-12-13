@extends('layouts.app')
@section('title', 'Ringkasan Akademik')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Ikhtisar Kehadiran Hari Ini</h2>
    <p class="text-muted mb-0">Selamat datang kembali, {{ Auth::user()->name }}. Pantau statistik kelas dan presensi siswa secara langsung.</p>
    <div class="ornament-divider"></div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card-classic p-4 h-100" style="border-top: 4px solid #13382C;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small text-uppercase fw-bold">Total Siswa</span>
                <i class="bi bi-people fs-4" style="color: #13382C;"></i>
            </div>
            <h2 class="fw-bold mb-0">{{ $totalSiswa }}</h2>
            <small class="text-muted">Peserta didik terdaftar</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-classic p-4 h-100" style="border-top: 4px solid #B68D40;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small text-uppercase fw-bold">Rombongan Belajar</span>
                <i class="bi bi-journal-bookmark fs-4" style="color: #B68D40;"></i>
            </div>
            <h2 class="fw-bold mb-0">{{ $totalKelas }}</h2>
            <small class="text-muted">Kelas aktif</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-classic p-4 h-100" style="border-top: 4px solid #198754;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small text-uppercase fw-bold">Hadir Hari Ini</span>
                <i class="bi bi-person-check fs-4 text-success"></i>
            </div>
            <h2 class="fw-bold mb-0 text-success">{{ $hadirHariIni }}</h2>
            <small class="text-muted">Tanggal {{ date('d/m/Y') }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-classic p-4 h-100" style="border-top: 4px solid #DC3545;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small text-uppercase fw-bold">Izin / Sakit / Alpa</span>
                <i class="bi bi-person-x fs-4 text-danger"></i>
            </div>
            <h2 class="fw-bold mb-0 text-danger">{{ $tidakHadirHariIni }}</h2>
            <small class="text-muted">Tanggal {{ date('d/m/Y') }}</small>
        </div>
    </div>
</div>

<div class="card-classic p-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h4 class="fw-bold" style="color: #13382C;">Akses Cepat Administrasi</h4>
            <p class="text-muted mb-md-0">Mulai pencatatan presensi harian atau unduh arsip laporan kehadiran bulanan dalam format PDF resmi.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('kehadiran.index') }}" class="btn btn-emerald me-2"><i class="bi bi-pencil-square me-1"></i> Isi Absensi</a>
            <a href="{{ route('kehadiran.rekap') }}" class="btn btn-gold"><i class="bi bi-printer me-1"></i> Rekap PDF</a>
        </div>
    </div>
</div>
@endsection