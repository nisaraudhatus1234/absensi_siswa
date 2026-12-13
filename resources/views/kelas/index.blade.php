@extends('layouts.app')
@section('title', 'Manajemen Data Kelas')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Manajemen Rombongan Belajar</h2>
    <p class="text-muted mb-0">Kelola daftar kelas dan wali kelas sebelum menambahkan data siswa.</p>
    <div class="ornament-divider"></div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card-classic">
            <div class="card-classic-header">
                <h5 class="fw-bold mb-0" style="color: #13382C;">Tambah Kelas Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kode Kelas</label>
                        <input type="text" name="kode_kelas" class="form-control" placeholder="Contoh: X-IPA-1" required>
                        @error('kode_kelas') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X Ilmu Pengetahuan Alam 1" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Wali Kelas</label>
                        <input type="text" name="wali_kelas" class="form-control" placeholder="Nama lengkap wali kelas" required>
                    </div>
                    <button type="submit" class="btn btn-emerald w-100">Simpan Data Kelas</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card-classic">
            <div class="card-classic-header">
                <h5 class="fw-bold mb-0" style="color: #13382C;">Daftar Kelas Terdaftar</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-classic mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Kelas</th>
                                <th>Wali Kelas</th>
                                <th>Siswa</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelas as $k)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><span class="badge" style="background:#F3EAD8; color:#13382C;">{{ $k->kode_kelas }}</span></td>
                                <td class="fw-semibold">{{ $k->nama_kelas }}</td>
                                <td>{{ $k->wali_kelas }}</td>
                                <td>{{ $k->siswa_count }} Siswa</td>
                                <td>
                                    <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kelas ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data kelas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection