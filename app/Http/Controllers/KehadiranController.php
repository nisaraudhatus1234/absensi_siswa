<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Kehadiran;
use Barryvdh\DomPDF\Facade\Pdf;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $kelasId = $request->kelas_id;

        $siswa = [];
        $absensiTersimpan = [];

        if ($kelasId) {
            $siswa = Siswa::where('kelas_id', $kelasId)->orderBy('nama_siswa', 'asc')->get();
            $absensiTersimpan = Kehadiran::where('tanggal', $tanggal)
                ->whereIn('siswa_id', $siswa->pluck('id'))
                ->get()
                ->keyBy('siswa_id');
        }

        return view('kehadiran.index', compact('kelas', 'siswa', 'tanggal', 'kelasId', 'absensiTersimpan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array',
        ]);

        foreach ($request->status as $siswaId => $status) {
            Kehadiran::updateOrCreate(
                ['siswa_id' => $siswaId, 'tanggal' => $request->tanggal],
                ['status' => $status, 'keterangan' => $request->keterangan[$siswaId] ?? null]
            );
        }

        return redirect()->route('kehadiran.index', [
            'kelas_id' => $request->kelas_id,
            'tanggal' => $request->tanggal
        ])->with('success', 'Presensi kehadiran siswa berhasil dicatat.');
    }

    public function rekap(Request $request)
    {
        $kelas = Kelas::all();
        $bulan = $request->bulan ?? date('Y-m');
        $kelasId = $request->kelas_id;

        $query = Siswa::with(['kelas', 'kehadiran' => function ($q) use ($bulan) {
            $q->where('tanggal', 'like', $bulan . '%');
        }]);

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $rekapSiswa = $query->orderBy('nama_siswa', 'asc')->get();

        return view('kehadiran.rekap', compact('kelas', 'rekapSiswa', 'bulan', 'kelasId'));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->bulan ?? date('Y-m');
        $kelasId = $request->kelas_id;
        $namaKelas = $kelasId ? Kelas::find($kelasId)->nama_kelas : 'Semua Kelas';

        $query = Siswa::with(['kelas', 'kehadiran' => function ($q) use ($bulan) {
            $q->where('tanggal', 'like', $bulan . '%');
        }]);

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $rekapSiswa = $query->orderBy('nama_siswa', 'asc')->get();

        $pdf = Pdf::loadView('kehadiran.pdf', compact('rekapSiswa', 'bulan', 'namaKelas'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Kehadiran-Siswa-' . $bulan . '.pdf');
    }
}