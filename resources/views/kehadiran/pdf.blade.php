<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Kehadiran Siswa</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12px; color: #1a1a1a; }
        .kop { text-align: center; border-bottom: 3px double #13382C; padding-bottom: 10px; margin-bottom: 15px; }
        .kop h2 { margin: 0; color: #13382C; letter-spacing: 1px; }
        .kop p { margin: 3px 0 0; font-size: 11px; }
        .meta { margin-bottom: 15px; width: 100%; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #333; padding: 6px; text-align: center; }
        table.data th { background-color: #13382C; color: #ffffff; }
        table.data td.left { text-align: left; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { text-align: right; border: none; padding-right: 40px; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>LAPORAN REKAPITULASI KEHADIRAN SISWA</h2>
        <p>AKADEMIA LEDGER — SISTEM INFORMASI PRESENSI & ADMINISTRASI SEKOLAH</p>
    </div>

    <table class="meta">
        <tr>
            <td><strong>Kelas:</strong> {{ $namaKelas }}</td>
            <td style="text-align: right;"><strong>Periode Bulan:</strong> {{ \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="13%">NIS</th>
                <th width="27%">Nama Lengkap Siswa</th>
                <th width="18%">Kelas</th>
                <th width="6%">Hadir</th>
                <th width="6%">Izin</th>
                <th width="6%">Sakit</th>
                <th width="6%">Alpa</th>
                <th width="8%">Terlambat</th>
                <th width="6%">%</th>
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
                $persen = $total > 0 ? round((($h + $t) / $total) * 100) : 0;
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->nis }}</td>
                <td class="left">{{ $s->nama_siswa }}</td>
                <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $h }}</td>
                <td>{{ $i }}</td>
                <td>{{ $sk }}</td>
                <td>{{ $a }}</td>
                <td>{{ $t }}</td>
                <td>{{ $persen }}%</td>
            </tr>
            @empty
            <tr><td colspan="10">Data kehadiran tidak ditemukan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>
                Dicetak pada: {{ date('d-m-Y') }}<br>
                Guru / Wali Kelas,<br><br><br><br>
                <strong><u>{{ Auth::user()->name }}</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>