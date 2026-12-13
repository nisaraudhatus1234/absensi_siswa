@extends('layouts.app')
@section('title', 'Ubah Data Siswa')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Pembaruan Biodata Siswa</h2>
    <div class="ornament-divider"></div>
</div>

<div class="card-classic col-lg-8">
    <div class="card-body p-4">
        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required>
                    @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold">Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id', $siswa->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Lengkap Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Alamat Domisili</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>
            <button type="submit" class="btn btn-emerald">Simpan Perubahan</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary ms-2">Kembali</a>
        </form>
    </div>
</div>
@endsection