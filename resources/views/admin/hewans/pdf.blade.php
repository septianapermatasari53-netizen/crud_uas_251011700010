<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Hewan Peliharaan</title>
    <style>
        body { color: #20342c; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { margin: 0 0 5px; font-size: 20px; }
        p { margin: 0 0 18px; color: #66746c; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #dce5dc; text-align: left; }
        th { color: #244b3b; background: #e8efe7; }
        .center { text-align: center; }
        .footer { margin-top: 16px; color: #66746c; font-size: 9px; }
    </style>
</head>
<body>
    <h1>Laporan Data Hewan Peliharaan</h1>
    <p>Sahabat Satwa · Dicetak {{ now()->format('d M Y H:i') }} · Total {{ $hewans->count() }} data</p>
    <table>
        <thead>
            <tr>
                <th class="center">ID Hewan</th>
                <th>Nama Hewan</th>
                <th>Jenis</th>
                <th>Usia</th>
                <th>Pemilik</th>
                <th>Ras / Spesies</th>
                <th>Gambar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($hewans as $hewan)
                <tr>
                    <td class="center">HWN-{{ str_pad((string) $hewan->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $hewan->nama_hewan }}</td>
                    <td>{{ $hewan->jenis }}</td>
                    <td>{{ $hewan->usia }} tahun</td>
                    <td>{{ $hewan->pemilik }}</td>
                    <td>{{ $hewan->ras_spesies }}</td>
                    <td>{{ $hewan->gambar ? 'Tersimpan' : 'Tidak ada' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">Belum ada data hewan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">Dokumen laporan Sahabat Satwa · NIM 251011700010</div>
</body>
</html>
