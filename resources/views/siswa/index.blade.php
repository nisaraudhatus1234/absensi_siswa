@extends('layouts.app')
@section('title', 'Direktori Data Siswa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
    <div>
        <h2 class="fw-bold mb-1" style="color: #13382C;">Direktori Peserta Didik</h2>
        <p class="text-muted mb-0">Daftar seluruh siswa aktif berdasarkan pembagian kelas.</p>
        <div class="ornament-divider"></div>
    </div>
    <a href="{{ route('siswa.create') }}" class="btn btn-emerald"><i class="bi bi-plus-lg me-1"></i> Tambah Siswa Baru</a>
</div>

<div class="card-classic mb-4 p-3">
    <form method="GET" action="{{ route('siswa.index') }}" class="row g-2 align-items-center">
        <div class="col-md-4">
            <select name="kelas_id" class="form-select">
                <option value="">-- Tampilkan Semua Kelas --</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-gold">Filter Kelas</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card-classic">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-classic mb-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $s->nis }}</td>
                        <td>{{ $s->nama_siswa }}</td>
                        <td>{{ $s->jenis_kelamin }}</td>
                        <td><span class="badge" style="background:#F3EAD8; color:#13382C;">{{ $s->kelas->nama_kelas ?? '-' }}</span></td>
                        <td>
                            <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data siswa terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection