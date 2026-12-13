<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Siswa;

class SmkLengkapSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKelas = [
            // ================= KELAS X (10) =================
            ['kode_kelas' => 'X-RPL-1',   'nama_kelas' => 'X Rekayasa Perangkat Lunak 1',        'wali_kelas' => 'Ahmad Fauzi, S.Kom.'],
            ['kode_kelas' => 'X-TKJ-1',   'nama_kelas' => 'X Teknik Komputer dan Jaringan 1',    'wali_kelas' => 'Rina Marlina, S.Kom., M.Pd.'],
            ['kode_kelas' => 'X-DKV-1',   'nama_kelas' => 'X Desain Komunikasi Visual 1',        'wali_kelas' => 'Budi Santoso, S.Sn.'],
            ['kode_kelas' => 'X-AKL-1',   'nama_kelas' => 'X Akuntansi dan Keuangan Lembaga 1',  'wali_kelas' => 'Siti Aminah, S.E., M.Ak.'],
            ['kode_kelas' => 'X-MPLB-1',  'nama_kelas' => 'X Manajemen Perkantoran 1',           'wali_kelas' => 'Dewi Sartika, S.Pd.'],
            ['kode_kelas' => 'X-PM-1',    'nama_kelas' => 'X Pemasaran / Bisnis Digital 1',      'wali_kelas' => 'Hendra Wijaya, S.E.'],
            ['kode_kelas' => 'X-TKR-1',   'nama_kelas' => 'X Teknik Kendaraan Ringan 1',         'wali_kelas' => 'Ir. Dedi Supriyadi, S.T.'],
            ['kode_kelas' => 'X-TSM-1',   'nama_kelas' => 'X Teknik Sepeda Motor 1',             'wali_kelas' => 'Eko Prasetyo, S.T.'],
            ['kode_kelas' => 'X-TITL-1',  'nama_kelas' => 'X Teknik Instalasi Tenaga Listrik 1',  'wali_kelas' => 'Agus Salim, S.T., M.T.'],
            ['kode_kelas' => 'X-KUL-1',   'nama_kelas' => 'X Kuliner / Tata Boga 1',             'wali_kelas' => 'Novi Rahmawati, S.Pd.'],
            ['kode_kelas' => 'X-BUS-1',   'nama_kelas' => 'X Desain dan Produksi Busana 1',      'wali_kelas' => 'Fitri Handayani, S.Pd.'],
            ['kode_kelas' => 'X-PH-1',    'nama_kelas' => 'X Perhotelan 1',                      'wali_kelas' => 'Rizki Pratama, S.Par.'],
            ['kode_kelas' => 'X-FARM-1',  'nama_kelas' => 'X Teknologi Farmasi 1',               'wali_kelas' => 'apt. Melati Putri, S.Farm.'],
            ['kode_kelas' => 'X-KEP-1',   'nama_kelas' => 'X Layanan Kesehatan / Keperawatan 1', 'wali_kelas' => 'Ns. Ratna Sari, S.Kep.'],

            // ================= KELAS XI (11) =================
            ['kode_kelas' => 'XI-RPL-1',  'nama_kelas' => 'XI Rekayasa Perangkat Lunak 1',       'wali_kelas' => 'Nisa Raudhatus Saidah, S.Pd.'],
            ['kode_kelas' => 'XI-TKJ-1',  'nama_kelas' => 'XI Teknik Komputer dan Jaringan 1',   'wali_kelas' => 'Fajar Nugroho, S.Kom.'],
            ['kode_kelas' => 'XI-DKV-1',  'nama_kelas' => 'XI Desain Komunikasi Visual 1',       'wali_kelas' => 'Indah Permata, S.Ds.'],
            ['kode_kelas' => 'XI-AKL-1',  'nama_kelas' => 'XI Akuntansi dan Keuangan Lembaga 1', 'wali_kelas' => 'Yuliana, S.E.'],
            ['kode_kelas' => 'XI-MPLB-1', 'nama_kelas' => 'XI Manajemen Perkantoran 1',          'wali_kelas' => 'Rahmat Hidayat, S.Pd.'],
            ['kode_kelas' => 'XI-PM-1',   'nama_kelas' => 'XI Pemasaran / Bisnis Digital 1',     'wali_kelas' => 'Sri Wahyuni, S.E.'],
            ['kode_kelas' => 'XI-TKR-1',  'nama_kelas' => 'XI Teknik Kendaraan Ringan 1',        'wali_kelas' => 'Surya Dinata, S.T.'],
            ['kode_kelas' => 'XI-TSM-1',  'nama_kelas' => 'XI Teknik Sepeda Motor 1',            'wali_kelas' => 'Andi Saputra, S.T.'],
            ['kode_kelas' => 'XI-TITL-1', 'nama_kelas' => 'XI Teknik Instalasi Tenaga Listrik 1', 'wali_kelas' => 'Bambang Hermanto, S.T.'],
            ['kode_kelas' => 'XI-KUL-1',  'nama_kelas' => 'XI Kuliner / Tata Boga 1',            'wali_kelas' => 'Lestari Wulandari, S.Pd.'],
            ['kode_kelas' => 'XI-BUS-1',  'nama_kelas' => 'XI Desain dan Produksi Busana 1',     'wali_kelas' => 'Ayu Kartika, S.Pd.'],
            ['kode_kelas' => 'XI-PH-1',   'nama_kelas' => 'XI Perhotelan 1',                     'wali_kelas' => 'Dimas Anggara, S.Tr.Par.'],
            ['kode_kelas' => 'XI-FARM-1', 'nama_kelas' => 'XI Teknologi Farmasi 1',              'wali_kelas' => 'apt. Gilang Ramadhan, S.Farm.'],
            ['kode_kelas' => 'XI-KEP-1',  'nama_kelas' => 'XI Layanan Kesehatan / Keperawatan 1','wali_kelas' => 'Ns. Maya Anggraini, S.Kep.'],

            // ================= KELAS XII (12) =================
            ['kode_kelas' => 'XII-RPL-1', 'nama_kelas' => 'XII Rekayasa Perangkat Lunak 1',      'wali_kelas' => 'Drs. H. Syamsul Bahri, M.Kom.'],
            ['kode_kelas' => 'XII-TKJ-1', 'nama_kelas' => 'XII Teknik Komputer dan Jaringan 1',  'wali_kelas' => 'Nurul Hidayah, S.Kom.'],
            ['kode_kelas' => 'XII-DKV-1', 'nama_kelas' => 'XII Desain Komunikasi Visual 1',      'wali_kelas' => 'Reza Pahlevi, S.Sn.'],
            ['kode_kelas' => 'XII-AKL-1', 'nama_kelas' => 'XII Akuntansi dan Keuangan Lembaga 1','wali_kelas' => 'Dra. Hj. Rosmawati, M.M.'],
            ['kode_kelas' => 'XII-MPLB-1','nama_kelas' => 'XII Manajemen Perkantoran 1',         'wali_kelas' => 'Taufik Hidayat, S.Pd., M.Pd.'],
            ['kode_kelas' => 'XII-PM-1',  'nama_kelas' => 'XII Pemasaran / Bisnis Digital 1',    'wali_kelas' => 'Wulan Dari, S.E.'],
            ['kode_kelas' => 'XII-TKR-1', 'nama_kelas' => 'XII Teknik Kendaraan Ringan 1',       'wali_kelas' => 'Ir. Zulkifli, S.T.'],
            ['kode_kelas' => 'XII-TSM-1', 'nama_kelas' => 'XII Teknik Sepeda Motor 1',           'wali_kelas' => 'Rudi Hartono, S.T.'],
            ['kode_kelas' => 'XII-TITL-1','nama_kelas' => 'XII Teknik Instalasi Tenaga Listrik 1','wali_kelas' => 'Slamet Riyadi, S.T.'],
            ['kode_kelas' => 'XII-KUL-1', 'nama_kelas' => 'XII Kuliner / Tata Boga 1',           'wali_kelas' => 'Kartini, S.Pd.'],
            ['kode_kelas' => 'XII-BUS-1', 'nama_kelas' => 'XII Desain dan Produksi Busana 1',    'wali_kelas' => 'Siti Nurhaliza, S.Pd.'],
            ['kode_kelas' => 'XII-PH-1',  'nama_kelas' => 'XII Perhotelan 1',                    'wali_kelas' => 'Bayu Setiawan, S.Par.'],
            ['kode_kelas' => 'XII-FARM-1','nama_kelas' => 'XII Teknologi Farmasi 1',             'wali_kelas' => 'apt. Putri Maharani, S.Farm.'],
            ['kode_kelas' => 'XII-KEP-1', 'nama_kelas' => 'XII Layanan Kesehatan / Keperawatan 1','wali_kelas' => 'Ns. Dewi Anggraini, S.Kep.'],
        ];

        foreach ($daftarKelas as $item) {
            $kelas = Kelas::firstOrCreate(
                ['kode_kelas' => $item['kode_kelas']],
                [
                    'nama_kelas' => $item['nama_kelas'],
                    'wali_kelas' => $item['wali_kelas'],
                ]
            );

            // Tambahkan 3 siswa contoh per kelas agar siap langsung diuji absensinya
            for ($i = 1; $i <= 3; $i++) {
                $nis = '2026' . str_pad($kelas->id, 2, '0', STR_PAD_LEFT) . str_pad($i, 3, '0', STR_PAD_LEFT);
                Siswa::firstOrCreate(
                    ['nis' => $nis],
                    [
                        'nama_siswa'    => 'Siswa ' . $i . ' ' . $item['kode_kelas'],
                        'jenis_kelamin' => ($i % 2 == 1) ? 'Laki-laki' : 'Perempuan',
                        'alamat'        => 'Jl. Pendidikan No. ' . ($i * 10),
                        'kelas_id'      => $kelas->id,
                    ]
                );
            }
        }
    }
}