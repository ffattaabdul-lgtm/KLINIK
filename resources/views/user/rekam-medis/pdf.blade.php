<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekam Medis - {{ $rekamMedis->pasien->nama_lengkap }}</title>
    <style>
        @page {
            margin: 28px 34px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #1E293B;
            margin: 0;
        }

        /* ===== KOP SURAT ===== */
        .kop {
            width: 100%;
            border-bottom: 2px solid #2563EB;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .kop table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop .logo-cell {
            width: 42px;
            vertical-align: middle;
        }

        .kop .logo-box {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #2563EB;
            color: #fff;
            text-align: center;
            line-height: 36px;
            font-size: 16px;
            font-weight: bold;
        }

        .kop .klinik-nama {
            font-size: 16px;
            font-weight: bold;
            color: #0F172A;
        }

        .kop .klinik-sub {
            font-size: 10px;
            color: #64748B;
        }

        .kop .doc-title {
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            color: #2563EB;
        }

        .kop .doc-sub {
            text-align: right;
            font-size: 9.5px;
            color: #94A3B8;
        }

        /* ===== INFO PASIEN ===== */
        .box {
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .box-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #2563EB;
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 8px;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.info-table td {
            padding: 3px 4px;
            font-size: 11.5px;
            vertical-align: top;
        }

        table.info-table td.label {
            color: #94A3B8;
            width: 32%;
        }

        table.info-table td.value {
            color: #0F172A;
            font-weight: bold;
            width: 68%;
        }

        /* ===== SECTION ===== */
        .section {
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 11.5px;
            font-weight: bold;
            color: #0F172A;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .section-body {
            font-size: 11.5px;
            color: #334155;
            line-height: 1.6;
        }

        /* ===== RESEP TABLE ===== */
        table.resep-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }

        table.resep-table th {
            background: #F8FAFC;
            text-align: left;
            font-size: 10px;
            color: #64748B;
            text-transform: uppercase;
            padding: 6px 8px;
            border-bottom: 1px solid #E2E8F0;
        }

        table.resep-table td {
            padding: 7px 8px;
            font-size: 11.5px;
            border-bottom: 1px solid #F1F5F9;
            color: #1E293B;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #E2E8F0;
            font-size: 9.5px;
            color: #94A3B8;
            text-align: center;
        }

        .ttd-wrap {
            width: 100%;
            margin-top: 26px;
        }

        .ttd-wrap table {
            width: 100%;
        }

        .ttd-cell {
            width: 50%;
            text-align: center;
            font-size: 11px;
            color: #334155;
        }

        .ttd-line {
            margin-top: 46px;
            border-top: 1px solid #94A3B8;
            padding-top: 4px;
        }
    </style>
</head>

<body>

    {{-- ===== KOP SURAT ===== --}}
    <div class="kop">
        <table>
            <tr>
                <td class="logo-cell">
                    <div class="logo-box">+</div>
                </td>
                <td>
                    <div class="klinik-nama">Klinik Sehat</div>
                    <div class="klinik-sub">Sistem Informasi Klinik</div>
                </td>
                <td>
                    <div class="doc-title">REKAM MEDIS PASIEN</div>
                    <div class="doc-sub">Dokumen ini bersifat rahasia</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== INFO PASIEN & KUNJUNGAN ===== --}}
    <div class="box">
        <div class="box-title">Informasi Pasien &amp; Kunjungan</div>
        <table class="info-table">
            <tr>
                <td class="label">Nama Pasien</td>
                <td class="value">{{ $rekamMedis->pasien->nama_lengkap ?? '-' }}</td>
                <td class="label">Tanggal Kunjungan</td>
                <td class="value">{{ \Carbon\Carbon::parse($rekamMedis->tanggal_periksa)->translatedFormat('d MMMM Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="value">{{ ($rekamMedis->pasien->jenis_kelamin ?? '') === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td class="label">Waktu</td>
                <td class="value">{{ \Carbon\Carbon::parse($rekamMedis->tanggal_periksa)->format('H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="label">Dokter Pemeriksa</td>
                <td class="value">dr. {{ $rekamMedis->dokter->nama_lengkap ?? '-' }}</td>
                <td class="label">Poli / Spesialisasi</td>
                <td class="value">{{ $rekamMedis->dokter->spesialisasi ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- ===== KELUHAN & DIAGNOSIS ===== --}}
    <div class="section">
        <div class="section-title">Keluhan Utama</div>
        <div class="section-body">{{ $rekamMedis->keluhan ?: '-' }}</div>
    </div>

    <div class="section">
        <div class="section-title">Diagnosis</div>
        <div class="section-body">{{ $rekamMedis->diagnosa ?: '-' }}</div>
    </div>

    @if($rekamMedis->tindakan)
    <div class="section">
        <div class="section-title">Tindakan</div>
        <div class="section-body">{{ $rekamMedis->tindakan }}</div>
    </div>
    @endif

    {{-- ===== RESEP OBAT ===== --}}
    @if($rekamMedis->resep_obat)
    <div class="section">
        <div class="section-title">Resep Obat</div>
        <table class="resep-table">
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th>Detail Resep</th>
                </tr>
            </thead>
            <tbody>
                @foreach(array_filter(array_map('trim', explode("\n", $rekamMedis->resep_obat))) as $i => $baris)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $baris }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($rekamMedis->catatan_dokter)
    <div class="section">
        <div class="section-title">Catatan Dokter</div>
        <div class="section-body">{{ $rekamMedis->catatan_dokter }}</div>
    </div>
    @endif

    {{-- ===== TANDA TANGAN ===== --}}
    <div class="ttd-wrap">
        <table>
            <tr>
                <td class="ttd-cell"></td>
                <td class="ttd-cell">
                    Klinik Sehat, {{ \Carbon\Carbon::now()->translatedFormat('d MMMM Y') }}<br>
                    <div class="ttd-line">dr. {{ $rekamMedis->dokter->nama_lengkap ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis oleh Sistem Informasi Klinik Sehat &mdash; data bersifat rahasia dan hanya untuk keperluan medis.
    </div>

</body>

</html>