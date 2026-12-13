@extends('layouts.app')
@section('title', 'Rekapitulasi Kehadiran')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Rekapitulasi & Arsip Laporan</h2>
    <p class="text-muted mb-0">Akumulasi kehadiran bulanan dan pencetakan dokumen resmi PDF.</p>
    <div class="ornament-divider"></div>
</div>

<div class="card-classic p-4 mb-4">
    <form method="GET" action="{{ route('kehadiran.rekap') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Filter Kelas</label>
            <select name="kelas_id" class="form-select">
                <option value="">-- Semua Kelas --</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Periode Bulan</label>
            <input type="month" name="bulan" class="form-control" value="{{ $bulan }}">
        </div>
        <div class="col-md-5 d-flex gap-2">
            <button type="submit" class="btn btn-emerald flex-grow-1"><i class="bi bi-filter me-1"></i> Tampilkan</button>
            <a href="{{ route('kehadiran.pdf', request()->query()) }}" target="_blank" class="btn btn-gold">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak Laporan PDF
            </a>
        </div>
    </form>
</div>

<div class="card-classic">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-classic mb-0 text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th class="text-start">Nama Siswa</th>
                        <th>Kelas</th>
                        <th class="text-success">Hadir</th>
                        <th class="text-info">Izin</th>
                        <th class="text-warning">Sakit</th>
                        <th class="text-danger">Alpa</th>
                        <th class="text-secondary">Terlambat</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekapSiswa as $s)
                    @php
                        $h = $s->kehadiran->where('status', 'Hadir')->count();
                        $i = $s->kehadiran->where('status', 'Izin')->count();
                        $sk = $s->kehadiran->where('status', 'Sakit')->count();
                        $a = $s->kehadiran->where('status', 'Alpa')->count();
                        $t = $s->kehadiran->where('status', 'Terlambat')->count();
                        $total = $h + $i + $sk + $a + $t;
                        $persen = $total > 0 ? round((($h + $t) / $total) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->nis }}</td>
                        <td class="text-start fw-semibold">{{ $s->nama_siswa }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td class="fw-bold text-success">{{ $h }}</td>
                        <td>{{ $i }}</td>
                        <td>{{ $sk }}</td>
                        <td class="text-danger fw-bold">{{ $a }}</td>
                        <td class="text-secondary fw-bold">{{ $t }}</td>
                        <td><span class="badge bg-dark">{{ $persen }}%</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="py-4 text-muted">Belum ada data rekapitulasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection