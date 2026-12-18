<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan APBDes — {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1f2937; margin: 24px; font-size: 13px; }
        .toolbar { display: flex; justify-content: flex-end; gap: 8px; margin-bottom: 16px; }
        .btn { padding: 8px 16px; border-radius: 6px; border: 1px solid #d1d5db; background: #174B3A; color: #fff; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-outline { background: #fff; color: #374151; }
        .header { text-align: center; border-bottom: 3px double #174B3A; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; color: #174B3A; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; font-size: 11px; text-transform: uppercase; color: #374151; }
        .num { text-align: right; white-space: nowrap; }
        .center { text-align: center; }
        .footer { margin-top: 28px; display: flex; justify-content: space-between; font-size: 12px; color: #4b5563; }
        @media print {
            .toolbar { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h1>Pemerintah {{ $profile?->nama_desa ?? 'Desa Kampung Baru' }}</h1>
        <p>Kec. {{ $profile?->kecamatan ?? 'Singkil Utara' }}, Kab. {{ $profile?->kabupaten ?? 'Aceh Singkil' }}</p>
        <p style="font-weight: 700; margin-top: 8px; font-size: 14px;">REKAPITULASI LAPORAN APBDES</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="center">Tahun</th>
                <th class="num">Total Pendapatan</th>
                <th class="num">Total Belanja</th>
                <th class="num">Pembiayaan</th>
                <th class="center">Realisasi</th>
                <th class="center">Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($budgets as $b)
            <tr>
                <td class="center"><strong>{{ $b->tahun_anggaran }}</strong></td>
                <td class="num">{{ $b->formatted_pendapatan }}</td>
                <td class="num">{{ $b->formatted_belanja }}</td>
                <td class="num">{{ $b->formatted_pembiayaan }}</td>
                <td class="center">{{ $b->realisasi_persen }}%</td>
                <td class="center">{{ $b->is_published ? 'Dipublikasi' : 'Draft' }}</td>
                <td>{{ $b->keterangan ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="center">Belum ada data laporan APBDes.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <span>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        <span>{{ $profile?->nama_kades ?? 'Kepala Desa Kampung Baru' }}</span>
    </div>

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 300);
        });
    </script>
</body>
</html>
