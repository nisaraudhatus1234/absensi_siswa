@extends('layouts.app')
@section('title', 'Lembar Presensi Harian')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Lembar Presensi Harian</h2>
    <p class="text-muted mb-0">Pilih kelas dan tanggal pembelajaran untuk mencatat status kehadiran siswa.</p>
    <div class="ornament-divider"></div>
</div>

<div class="card-classic p-4 mb-4">
    <form method="GET" action="{{ route('kehadiran.index') }}" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Pilih Kelas</label>
            <select name="kelas_id" class="form-select" required>
                <option value="">-- Pilih Rombongan Belajar --</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Tanggal Presensi</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" required>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-emerald w-100"><i class="bi bi-search me-1"></i> Tampilkan Daftar Siswa</button>
        </div>
    </form>
</div>

@if ($kelasId)
<form action="{{ route('kehadiran.store') }}" method="POST">
    @csrf
    <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

    <div class="card-classic">
        <div class="card-classic-header d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0" style="color: #13382C;">Daftar Hadir Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d-m-Y') }}</h5>
            <button type="submit" class="btn btn-gold"><i class="bi bi-save me-1"></i> Simpan Semua Presensi</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-classic mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="13%">NIS</th>
                            <th>Nama Siswa</th>
                            <th width="42%">Status Kehadiran</th>
                            <th>Catatan / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswa as $s)
                        @php $currentStatus = $absensiTersimpan[$s->id]->status ?? 'Hadir'; @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $s->nis }}</td>
                            <td class="fw-semibold">{{ $s->nama_siswa }}</td>
                            <td>
                                <div class="btn-group w-100" role="group">
                                    @foreach (['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpa' => 'danger', 'Terlambat' => 'secondary'] as $st => $clr)
                                        <input type="radio" class="btn-check" name="status[{{ $s->id }}]" id="st_{{ $s->id }}_{{ $st }}" value="{{ $st }}" {{ $currentStatus == $st ? 'checked' : '' }}>
                                        <label class="btn btn-outline-{{ $clr }} btn-sm" for="st_{{ $s->id }}_{{ $st }}">{{ $st }}</label>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <input type="text" name="keterangan[{{ $s->id }}]" class="form-control form-control-sm" value="{{ $absensiTersimpan[$s->id]->keterangan ?? '' }}" placeholder="Opsional...">
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada siswa di kelas ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
@endif
@endsection