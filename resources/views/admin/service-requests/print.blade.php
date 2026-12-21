<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Surat — {{ $serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #111827; margin: 28px 40px; font-size: 14px; line-height: 1.6; }
        .toolbar { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px; font-family: 'Segoe UI', Arial, sans-serif; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; background: #174B3A; color: #fff; font-weight: 600; cursor: pointer; font-size: 13px; }
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 4px double #111827; padding-bottom: 12px; margin-bottom: 24px; }
        .kop img { width: 72px; height: 72px; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { margin: 0; font-size: 16px; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop-text h1 { margin: 2px 0; font-size: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .kop-text p { margin: 0; font-size: 12px; }
        .title { text-align: center; margin-bottom: 24px; }
        .title h3 { margin: 0; font-size: 16px; text-transform: uppercase; text-decoration: underline; }
        .title p { margin: 4px 0 0; font-size: 13px; }
        .data-table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .data-table td { padding: 4px 6px; vertical-align: top; }
        .data-table td:first-child { width: 190px; }
        .data-table td:nth-child(2) { width: 16px; }
        .ttd { margin-top: 44px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 260px; text-align: center; }
        .ttd-space { height: 72px; }
        @media print {
            .toolbar { display: none; }
            body { margin: 15mm 20mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <div class="kop">
        <img src="{{ $profile?->logo_url ?? asset('images/logo-desa.png') }}" alt="Logo Desa">
        <div class="kop-text">
            <h2>Pemerintah Kabupaten {{ $profile?->kabupaten ?? 'Aceh Singkil' }}</h2>
            <h2>Kecamatan {{ $profile?->kecamatan ?? 'Singkil Utara' }}</h2>
            <h1>Pemerintah Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}</h1>
            <p>{{ $profile?->alamat_kantor ?? 'Ketapang Indah, Kec. Singkil Utara, Kab. Aceh Singkil, Aceh 24787' }}</p>
        </div>
    </div>

    <div class="title">
        <h3>{{ $serviceRequest->service->nama_layanan ?? 'Surat Keterangan' }}</h3>
        <p>Nomor Registrasi: {{ $serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id }}</p>
    </div>

    <p>Yang bertanda tangan di bawah ini, Kepala Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}, Kecamatan {{ $profile?->kecamatan ?? 'Singkil Utara' }}, Kabupaten {{ $profile?->kabupaten ?? 'Aceh Singkil' }}, menerangkan dengan sebenarnya bahwa:</p>

    <table class="data-table">
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td><strong>{{ $serviceRequest->nama_pemohon }}</strong></td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>{{ $serviceRequest->nik }}</td>
        </tr>
        @if($serviceRequest->nomor_kk)
        <tr>
            <td>Nomor Kartu Keluarga</td>
            <td>:</td>
            <td>{{ $serviceRequest->nomor_kk }}</td>
        </tr>
        @endif
        @if($serviceRequest->kontak)
        <tr>
            <td>Nomor Kontak / HP</td>
            <td>:</td>
            <td>{{ $serviceRequest->kontak }}</td>
        </tr>
        @endif
        @if($serviceRequest->alamat)
        <tr>
            <td>Alamat Domisili</td>
            <td>:</td>
            <td>{{ $serviceRequest->alamat }}</td>
        </tr>
        @endif
        @if($serviceRequest->keperluan)
        <tr>
            <td>Keperluan / Keterangan</td>
            <td>:</td>
            <td style="white-space: pre-line;">{{ $serviceRequest->keperluan }}</td>
        </tr>
        @endif
    </table>

    <p>Demikian surat keterangan/pengantar ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd">
        <div class="ttd-box">
            <p>{{ $profile?->nama_desa ?? 'Kampung Baru' }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}</p>
            <div class="ttd-space"></div>
            <p><strong><u>{{ $kepalaDesa?->nama ?? $profile?->nama_kades ?? 'Kepala Desa Kampung Baru' }}</u></strong></p>
            @if(!empty($kepalaDesa?->nip))
                <p style="font-size: 10pt; margin-top: 2px;">NIP. {{ $kepalaDesa->nip }}</p>
            @endif
        </div>
    </div>

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 300);
        });
    </script>
</body>
</html>
