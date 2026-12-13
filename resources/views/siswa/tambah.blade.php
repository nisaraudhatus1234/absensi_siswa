@extends('layouts.app')
@section('title', 'Tambah Data Siswa')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #13382C;">Formulir Pendaftaran Siswa</h2>
    <div class="ornament-divider"></div>
</div>

<div class="card-classic col-lg-8">
    <div class="card-body p-4">
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" value="{{ old('nis') }}" required>
                    @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold">Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Lengkap Siswa</label>
                <input type="text" id="nama_siswa" name="nama_siswa" class="form-control" value="{{ old('nama_siswa') }}" required>
                <small class="text-muted">Pratinjau Kartu: <strong id="previewNama">{{ old('nama_siswa') ?: '-' }}</strong></small>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold">Alamat Domisili</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat') }}</textarea>
            </div>

            <hr class="my-4" style="border-color: var(--border-classic);">

            <div class="mb-3">
                <label class="form-label small fw-semibold d-block">Status Kehadiran Hari Ini ({{ date('d-m-Y') }})</label>
                <div class="btn-group w-100 flex-wrap" role="group">
                    @foreach ([
                        'Hadir' => 'success',
                        'Izin' => 'info',
                        'Sakit' => 'warning',
                        'Alpa' => 'danger',
                        'Terlambat' => 'secondary'
                    ] as $st => $clr)
                        <input type="radio" class="btn-check" name="status" id="status_{{ $st }}" value="{{ $st }}" {{ old('status', 'Hadir') == $st ? 'checked' : '' }}>
                        <label class="btn btn-outline-{{ $clr }}" for="status_{{ $st }}">{{ $st }}</label>
                    @endforeach
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Keterangan Kehadiran</label>
                <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Contoh: Surat dokter, izin acara keluarga, terlambat 15 menit (opsional)">
            </div>

            <button type="submit" class="btn btn-emerald">Simpan Data Siswa</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#nama_siswa').on('keyup', function() {
            let val = $(this).val().trim();
            $('#previewNama').text(val === '' ? '-' : val);
        });
    });
</script>
@endpush