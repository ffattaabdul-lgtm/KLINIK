<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekam Medis - {{ $rekam->pasien->nama_lengkap ?? '-' }}</title>
    <style>
        @page {
            margin: 28px 34px;
        }

        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12px;
            color: #1E293B;
            margin: 0;
        }

        /* ── Kop Surat ── */
        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .letterhead-table td {
            vertical-align: middle;
            padding: 0;
        }

        .clinic-logo {
            width: 56px;
            height: 56px;
        }

        .clinic-name {
            font-size: 18px;
            font-weight: bold;
            color: #1D4ED8;
            margin: 0;
        }

        .clinic-sub {
            font-size: 10.5px;
            color: #64748B;
            margin: 2px 0 0;
        }

        .clinic-contact {
            font-size: 9.5px;
            color: #64748B;
            text-align: right;
            line-height: 1.5;
        }

        .hr-double {
            border-top: 3px solid #1D4ED8;
            border-bottom: 1px solid #1D4ED8;
            height: 0;
            margin: 8px 0 16px;
            font-size: 1px;
            line-height: 1px;
        }

        .doc-title {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 4px;
            color: #0F172A;
        }

        .doc-sub {
            text-align: center;
            font-size: 10.5px;
            color: #64748B;
            margin: 0 0 18px;
        }

        /* ── Info pasien ── */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            background: #F8FAFC;
        }

        .info-table td {
            padding: 9px 12px;
            font-size: 11px;
            border: 1px solid #E2E8F0;
        }

        .info-label {
            color: #64748B;
            width: 26%;
        }

        .info-value {
            color: #0F172A;
            font-weight: bold;
            width: 24%;
        }

        .status-badge {
            display: inline-block;
            background: #DCFCE7;
            color: #15803D;
            font-size: 10px;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 10px;
        }

        /* ── Section ── */
        .section {
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1D4ED8;
            text-transform: uppercase;
            border-bottom: 1.5px solid #BFDBFE;
            padding-bottom: 5px;
            margin-bottom: 8px;
            letter-spacing: .4px;
        }

        .section-body {
            font-size: 11.5px;
            color: #334155;
            line-height: 1.6;
        }

        .diagnosa-box {
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-radius: 6px;
            padding: 10px 12px;
            font-weight: bold;
            color: #1D4ED8;
            font-size: 12.5px;
        }

        table.resep-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.resep-table td {
            padding: 6px 10px;
            font-size: 11px;
            border: 1px solid #BBF7D0;
            background: #F0FDF4;
            color: #14532D;
        }

        table.resep-table td.no {
            width: 24px;
            text-align: center;
            font-weight: bold;
            color: #15803D;
        }

        /* ── Tanda tangan ── */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 34px;
        }

        .ttd-table td {
            width: 50%;
            text-align: center;
            font-size: 11px;
            vertical-align: top;
        }

        .ttd-space {
            height: 60px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }

        .ttd-role {
            color: #64748B;
            font-size: 10px;
        }

        .footer-note {
            margin-top: 26px;
            font-size: 9px;
            color: #94A3B8;
            text-align: center;
            border-top: 1px solid #F1F5F9;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    {{-- KOP SURAT --}}
    <table class="letterhead-table">
        <tr>
            <td style="width:60px;">
                @if(!empty($pengaturan->logo) && file_exists(public_path('storage/'.$pengaturan->logo)))
                <img class="clinic-logo" src="{{ public_path('storage/'.$pengaturan->logo) }}">
                @else
                <div style="width:56px;height:56px;border-radius:50%;background:#1D4ED8;color:#fff;font-size:22px;font-weight:bold;text-align:center;line-height:56px;">
                    {{ strtoupper(substr($pengaturan->nama_klinik ?? 'K', 0, 1)) }}
                </div>
                @endif
            </td>
            <td>
                <p class="clinic-name">{{ $pengaturan->nama_klinik ?? 'Klinik Sehat' }}</p>
                <p class="clinic-sub">{{ $pengaturan->alamat ?? '-' }}</p>
            </td>
            <td class="clinic-contact">
                Telp: {{ $pengaturan->no_telepon ?? '-' }}<br>
                Email: {{ $pengaturan->email ?? '-' }}
            </td>
        </tr>
    </table>
    <div class="hr-double"></div>

    <p class="doc-title">Rekam Medis Pasien</p>
    <p class="doc-sub">No. Dokumen: RM/{{ str_pad($rekam->id, 5, '0', STR_PAD_LEFT) }}/{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->format('Y') }}</p>

    {{-- INFO PASIEN & KUNJUNGAN --}}
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Pasien</td>
            <td class="info-value">{{ $rekam->pasien->nama_lengkap ?? '-' }}</td>
            <td class="info-label">No. Rekam Medis</td>
            <td class="info-value">RM.{{ str_pad($rekam->pasien->id ?? 0, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="info-label">NIK</td>
            <td class="info-value">{{ $rekam->pasien->nik ?? '-' }}</td>
            <td class="info-label">Jenis Kelamin</td>
            <td class="info-value">{{ $rekam->pasien->jenis_kelamin ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Dokter Pemeriksa</td>
            <td class="info-value">dr. {{ $rekam->dokter->nama_lengkap ?? '-' }}</td>
            <td class="info-label">Spesialisasi</td>
            <td class="info-value">{{ $rekam->dokter->spesialisasi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Periksa</td>
            <td class="info-value">{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->locale('id')->isoFormat('D MMMM YYYY') }}, {{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->format('H:i') }} WIB</td>
            <td class="info-label">Status</td>
            <td class="info-value"><span class="status-badge">Selesai</span></td>
        </tr>
    </table>

    {{-- KELUHAN --}}
    <div class="section">
        <div class="section-title">Keluhan Utama</div>
        <div class="section-body">{{ $rekam->keluhan ?? '-' }}</div>
    </div>

    {{-- DIAGNOSA --}}
    <div class="section">
        <div class="section-title">Diagnosa</div>
        <div class="diagnosa-box">{{ $rekam->diagnosa ?? '-' }}</div>
    </div>

    {{-- TINDAKAN --}}
    <div class="section">
        <div class="section-title">Tindakan</div>
        <div class="section-body">{{ $rekam->tindakan ?? '-' }}</div>
    </div>

    {{-- RESEP OBAT --}}
    <div class="section">
        <div class="section-title">Resep Obat</div>
        @if($rekam->resep_obat)
        <table class="resep-table">
            @foreach(array_filter(preg_split('/[,\n]/', $rekam->resep_obat)) as $i => $obat)
            <tr>
                <td class="no">{{ $i + 1 }}</td>
                <td>{{ trim($obat) }}</td>
            </tr>
            @endforeach
        </table>
        @else
        <div class="section-body">Tidak ada resep.</div>
        @endif
    </div>

    {{-- CATATAN DOKTER --}}
    @if($rekam->catatan_dokter)
    <div class="section">
        <div class="section-title">Catatan Dokter</div>
        <div class="section-body">{{ $rekam->catatan_dokter }}</div>
    </div>
    @endif

    {{-- TANDA TANGAN --}}
    <table class="ttd-table">
        <tr>
            <td>
                Pasien,
                <div class="ttd-space"></div>
                <div class="ttd-name">{{ $rekam->pasien->nama_lengkap ?? '-' }}</div>
            </td>
            <td>
                {{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->locale('id')->isoFormat('D MMMM YYYY') }}<br>
                Dokter Pemeriksa,
                <div class="ttd-space"></div>
                <div class="ttd-name">dr. {{ $rekam->dokter->nama_lengkap ?? '-' }}</div>
                <div class="ttd-role">{{ $rekam->dokter->spesialisasi ?? '-' }}</div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini dicetak otomatis oleh Sistem Informasi {{ $pengaturan->nama_klinik ?? 'Klinik Sehat' }} pada {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm') }} WIB.
        Dokumen ini sah tanpa tanda tangan basah untuk keperluan administrasi internal.
    </div>

</body>

</html>