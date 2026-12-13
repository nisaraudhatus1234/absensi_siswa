<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Kehadiran;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelas');
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        $siswa = $query->orderBy('nama_siswa', 'asc')->get();
        $kelas = Kelas::all();
        return view('siswa.index', compact('siswa', 'kelas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.tambah', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:siswa,nis',
            'nama_siswa' => 'required|string|max:100',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
            'status' => 'nullable|in:Hadir,Izin,Sakit,Alpa,Terlambat',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::create($request->only([
            'nis', 'nama_siswa', 'jenis_kelamin', 'alamat', 'kelas_id'
        ]));

        // Simpan status kehadiran hari ini jika dipilih pada form tambah siswa
        if ($request->filled('status')) {
            Kehadiran::create([
                'siswa_id' => $siswa->id,
                'tanggal' => date('Y-m-d'),
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]);
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa dan status kehadiran awal berhasil disimpan.');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $validated = $request->validate([
            'nis' => ['required', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nama_siswa' => 'required|string|max:100',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $siswa->update($validated);
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}