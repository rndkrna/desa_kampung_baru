<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Surat — {{ $serviceRequest->nomor_tiket ?? '#' . $serviceRequest->id }}</title>
    <style>
        @page { size: A4; margin: 0; }
        body { font-family: 'Times New Roman', Times, serif; color: #111827; max-width: 210mm; margin: 24px auto; padding: 20mm 24mm; font-size: 12pt; line-height: 1.75; background: #fff; }
        p { text-align: justify; margin: 0 0 12px; }
        .toolbar { display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px; font-family: 'Segoe UI', Arial, sans-serif; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; background: #174B3A; color: #fff; font-weight: 600; cursor: pointer; font-size: 13px; }
        .kop { display: flex; align-items: center; gap: 16px; border-bottom: 4px double #111827; padding-bottom: 12px; margin-bottom: 28px; }
        .kop img { width: 74px; height: 74px; object-fit: contain; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h2 { margin: 0; font-size: 13pt; text-transform: uppercase; letter-spacing: 0.5px; line-height: 1.35; }
        .kop-text h1 { margin: 2px 0; font-size: 16pt; text-transform: uppercase; letter-spacing: 1px; line-height: 1.3; }
        .kop-text p { margin: 2px 0 0; font-size: 10pt; text-align: center; }
        .title { text-align: center; margin-bottom: 26px; }
        .title h3 { margin: 0; font-size: 13pt; text-transform: uppercase; text-decoration: underline; letter-spacing: 0.5px; }
        .title p { margin: 4px 0 0; font-size: 11pt; text-align: center; }
        .data-table { width: 100%; border-collapse: collapse; margin: 14px 0 18px 16px; }
        .data-table td { padding: 4px 6px; vertical-align: top; }
        .data-table td:first-child { width: 185px; }
        .data-table td:nth-child(2) { width: 16px; }
        .ttd { margin-top: 48px; display: flex; justify-content: flex-end; }
        .ttd-box { width: 260px; text-align: center; }
        .ttd-box p { text-align: center; margin: 0 0 2px; }
        .ttd-space { height: 74px; }
        @media print {
            .toolbar { display: none; }
            body { margin: 0; padding: 20mm 24mm; max-width: none; }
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
            @php
                $keperluanLines = array_filter(array_map('trim', explode("\n", $serviceRequest->keperluan)));
                $parsedRows = [];
                $plainNotes = [];
                foreach ($keperluanLines as $line) {
                    if (str_contains($line, ':')) {
                        [$lbl, $val] = explode(':', $line, 2);
                        $parsedRows[] = ['label' => trim($lbl), 'value' => trim($val)];
                    } else {
                        $plainNotes[] = $line;
                    }
                }
            @endphp
            @foreach($parsedRows as $row)
            <tr>
                <td>{{ $row['label'] }}</td>
                <td>:</td>
                <td>{{ $row['value'] }}</td>
            </tr>
            @endforeach
            @if(!empty($plainNotes))
            <tr>
                <td>Keperluan / Keterangan</td>
                <td>:</td>
                <td style="white-space: pre-line;">{{ implode("\n", $plainNotes) }}</td>
            </tr>
            @endif
        @endif
    </table>

    @php
        $layananLower = strtolower(($serviceRequest->service?->slug ?? '') . ' ' . ($serviceRequest->service?->nama_layanan ?? ''));
    @endphp

    @if(str_contains($layananLower, 'tidak-mampu') || str_contains($layananLower, 'sktm') || str_contains($layananLower, 'tidak mampu'))
        <p>Berdasarkan pengamatan dan data yang ada pada Pemerintah Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}, nama tersebut di atas benar merupakan warga desa kami yang tergolong keluarga kurang mampu / prasejahtera. Surat keterangan ini diberikan untuk keperluan pengurusan keringanan/beasiswa/bantuan sesuai keterangan di atas.</p>
    @elseif(str_contains($layananLower, 'usaha') || str_contains($layananLower, 'sku'))
        <p>Berdasarkan data dan keterangan yang ada, nama tersebut di atas benar merupakan warga Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }} yang memiliki dan menjalankan kegiatan usaha sebagaimana tercantum di atas dalam wilayah Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}.</p>
    @elseif(str_contains($layananLower, 'domisili'))
        <p>Nama tersebut di atas benar merupakan penduduk yang berdomisili dan bertempat tinggal di wilayah Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}, Kecamatan {{ $profile?->kecamatan ?? 'Singkil Utara' }}, Kabupaten {{ $profile?->kabupaten ?? 'Aceh Singkil' }}.</p>
    @elseif(str_contains($layananLower, 'nikah') || str_contains($layananLower, 'n1'))
        <p>Surat pengantar ini diberikan kepada yang bersangkutan sebagai kelengkapan administrasi pendaftaran pernikahan pada Kantor Urusan Agama (KUA) Kecamatan {{ $profile?->kecamatan ?? 'Singkil Utara' }}.</p>
    @elseif(str_contains($layananLower, 'kematian') || str_contains($layananLower, 'waris'))
        <p>Berdasarkan laporan dan data kependudukan desa, keterangan mengenai peristiwa kematian / hubungan ahli waris sebagaimana tercantum di atas adalah benar adanya dan tercatat di Pemerintah Desa {{ $profile?->nama_desa ?? 'Kampung Baru' }}.</p>
    @elseif(str_contains($layananLower, 'beda-nama') || str_contains($layananLower, 'beda nama'))
        <p>Berdasarkan dokumen kependudukan yang telah diverifikasi, kedua penulisan identitas sebagaimana tercantum di atas adalah milik satu orang yang sama, yakni pemohon tersebut.</p>
    @endif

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
