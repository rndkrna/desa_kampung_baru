<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template Surat Pernyataan Tidak Mampu (SKTM)</title>
    <style>
        @page { size: A4; margin: 0; }
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            max-width: 210mm;
            margin: 24px auto;
            padding: 22mm 24mm;
            font-size: 12pt;
            line-height: 1.75;
            background: #fff;
        }
        p { text-align: justify; margin: 0 0 12px; }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 24px;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            background: #174B3A;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
        }
        .btn-outline {
            background: #f3f4f6;
            color: #111827;
            border: 1px solid #d1d5db;
        }
        .title { text-align: center; margin-bottom: 28px; }
        .title h1 {
            margin: 0;
            font-size: 14pt;
            text-transform: uppercase;
            text-decoration: underline;
            letter-spacing: 0.5px;
        }
        .data-table { width: 100%; border-collapse: collapse; margin: 12px 0 18px 20px; }
        .data-table td { padding: 4px 6px; vertical-align: top; }
        .data-table td:first-child { width: 190px; }
        .data-table td:nth-child(2) { width: 16px; }
        .ttd-grid {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            gap: 24px;
        }
        .ttd-box { width: 250px; text-align: center; }
        .ttd-box p { text-align: center; margin: 0 0 2px; }
        .ttd-space { height: 74px; position: relative; }
        .materai {
            display: inline-block;
            border: 1px dashed #6b7280;
            padding: 4px 10px;
            font-size: 9pt;
            color: #4b5563;
            margin-top: 22px;
        }
        @media print {
            .toolbar { display: none; }
            body { margin: 0; padding: 22mm 24mm; max-width: none; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('services.manual') }}" class="btn btn-outline">&larr; Kembali</a>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>

    <div class="title">
        <h1>SURAT PERNYATAAN TIDAK MAMPU</h1>
    </div>

    <p>Saya yang bertanda tangan di bawah ini:</p>

    <table class="data-table">
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td>....................................................................................</td>
        </tr>
        <tr>
            <td>NIK</td>
            <td>:</td>
            <td>....................................................................................</td>
        </tr>
        <tr>
            <td>Tempat / Tanggal Lahir</td>
            <td>:</td>
            <td>....................................................................................</td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>Laki-laki / Perempuan</td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td>:</td>
            <td>....................................................................................</td>
        </tr>
        <tr>
            <td>Alamat Lengkap</td>
            <td>:</td>
            <td>Desa Kampung Baru, Kec. Singkil Utara, Kab. Aceh Singkil</td>
        </tr>
    </table>

    <p>
        Dengan ini menyatakan dengan sebenarnya bahwa saya/keluarga saya tergolong keluarga kurang mampu secara ekonomi (miskin/prasejahtera). Surat pernyataan ini dibuat untuk melengkapi persyaratan pengurusan
        <strong>Surat Keterangan Tidak Mampu (SKTM)</strong> guna keperluan:
        ................................................................................................................................................
    </p>

    <p>
        Demikian surat pernyataan ini saya buat dengan penuh kesadaran dan tanpa paksaan dari pihak mana pun. Apabila di kemudian hari pernyataan ini tidak benar, saya bersedia dituntut sesuai ketentuan hukum yang berlaku.
    </p>

    <div class="ttd-grid">
        <div class="ttd-box">
            <p>&nbsp;</p>
            <p>Mengetahui,</p>
            <p>Kepala Dusun ....................</p>
            <div class="ttd-space"></div>
            <p><strong><u>( ............................................ )</u></strong></p>
        </div>

        <div class="ttd-box">
            <p>Kampung Baru, ...... .................. 20.....</p>
            <p>Yang Membuat Pernyataan,</p>
            <div class="ttd-space">
                <span class="materai">Materai Rp 10.000</span>
            </div>
            <p><strong><u>( ............................................ )</u></strong></p>
        </div>
    </div>
</body>
</html>
