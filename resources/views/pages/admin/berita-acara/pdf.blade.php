<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara - {{ $ba->ba_code ?? 'Draft' }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 200px 50px 50px 50px; /* Tinggi Atas | Kanan | Bawah | Kiri */
            color: #000;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 14px;
        }
        .content {
            font-size: 12px;
            text-align: justify;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .main-table th, .main-table td {
            border: 1.5px solid #000;
            padding: 6px 10px;
            text-align: left;
        }
        .main-table th {
            background-color: #fff;
            text-align: center;
        }
        .signatures-container {
            margin-top: 30px;
            width: 100%;
        }
        .sig-block {
            width: 45%;
            display: inline-block;
            vertical-align: top;
            text-align: center;
        }
        .sig-center {
            width: 100%;
            text-align: center;
            margin-top: 20px;
        }
        .sig-space {
            height: 70px;
        }
        .page-break {
            page-break-after: always;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 16px;
        }
        .doc-list {
            list-style: none;
            padding: 0;
        }
        .doc-item {
            margin-bottom: 30px;
            display: inline-block;
            width: 48%; /* Menjamin 2 kolom muat */
            text-align: center;
            vertical-align: top;
        }
        .doc-img {
            max-width: 90%; /* Memberikan sedikit ruang di samping gambar */
            max-height: 200px;
            border: 1px solid #ddd;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BERITA ACARA SERAH TERIMA</h1>
        <p>NOMOR : {{ $ba->ba_code ?? '.................................' }}</p>
    </div>

    <div class="content">
        <p>Berdasarkan permintaan dari {{ $ba->faculty_unit }} 
        @if($ba->manual_report_code)
            nomor : {{ $ba->manual_report_code }}
        @endif
        tanggal {{ \Carbon\Carbon::parse($ba->laporan->created_at)->translatedFormat('d F Y') }} , maka pada hari ini {{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('l') }} Tanggal {{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('d') }} 
        Bulan {{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('F') }} 
        Tahun {{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('Y') }} telah dilakukan perbaikan alat oleh Badan SIMFOKOM, dengan rincian sebagai berikut:</p>

        <table class="main-table">
            <thead>
                <tr>
                    <th width="30">No.</th>
                    <th width="150">Item</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center">1</td>
                    <td>Nama Perangkat</td>
                    <td>{{ $ba->equipment_name }}</td>
                </tr>
                <tr>
                    <td align="center">2</td>
                    <td>Jenis Pengerjaan</td>
                    <td>{{ $ba->work_type }}</td>
                </tr>
                <tr>
                    <td align="center">3</td>
                    <td>Alat Yang Diganti/digunakan</td>
                    <td>{!! nl2br(e($ba->replaced_parts)) !!}</td>
                </tr>
                <tr>
                    <td align="center">4</td>
                    <td>Hari/Tanggal Laporan</td>
                    <td>{{ \Carbon\Carbon::parse($ba->laporan->created_at)->translatedFormat('l, d F Y') }}</td>
                </tr>
                <tr>
                    <td align="center">5</td>
                    <td>Fakultas / Unit</td>
                    <td>{{ $ba->laporan->pegawai->unit ?? '-' }}</td>
                </tr>
                <tr>
                    <td align="center">6</td>
                    <td>Tanggal Selesai</td>
                    <td>{{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('d F Y') }}</td>
                </tr>
            </tbody>
        </table>

        <p>Pekerjaan telah selesai dan telah dicoba dengan hasil baik serta dinyatakan bisa digunakan terhitung sejak tanggal penandatanganan berita acara ini. Demikian berita acara ini dibuat untuk dapat digunakan sebagaimana mestinya.</p>

        <div style="text-align: right; margin-right: 50px;">
            Pekanbaru, {{ \Carbon\Carbon::parse($ba->completion_date)->translatedFormat('d F Y') }}
        </div>

        <div class="signatures-container">
            <div class="sig-block">
                Yang Menerima,<br>
                <div class="sig-space"></div>
                <strong style="text-decoration: underline;">_______________________</strong>
            </div>
            <div class="sig-block" style="float: right;">
                Yang Menyerahkan,<br>
                <div class="sig-space"></div>
                <strong style="text-decoration: underline;">Agung Gema Abriansyah, S.S.T</strong>
            </div>
        </div>

        <div class="sig-center">
            Mengetahui<br>  
            Kepala Badan SIMFOKOM<br>
            <div class="sig-space"></div>
            @if(isset($headOfAgency))
                <strong style="text-decoration: underline;">{{ $headOfAgency->user->name }}</strong><br>
                {{ $headOfAgency->position ?? 'S.T., M.Cs., M.Kom.' }}
            @else
                <strong style="text-decoration: underline;">Ause Labellapansa, S.T., M.Cs., M.Kom.</strong>
            @endif
        </div>
    </div>

    @if($ba->documentations->count() > 0 || $ba->image)
        <div class="page-break"></div>
        <div style="text-align: center; margin-bottom: 30px;">
            <div class="doc-title" style="font-size: 20px; border-bottom: 2px solid #000; display: inline-block; padding-bottom: 5px;">
                DOKUMENTASI PENGERJAAN {{ $ba->equipment_name }} 
                <br>{{ $ba->laporan->pegawai->unit ?? '-' }}
            </div>
        </div>
        
        <div class="doc-list">


            <!-- Dokumentasi Inputan Baru (Multi-Foto) -->
            @foreach($ba->documentations as $doc)
                <div class="doc-item">
                    <img src="{{ public_path('storage/' . $doc->image) }}" class="doc-img"><br>
                    <span>{{ $doc->caption }}</span>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>
