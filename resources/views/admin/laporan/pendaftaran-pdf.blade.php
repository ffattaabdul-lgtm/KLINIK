<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pendaftaran</title>
    <style>
        @page {
            margin: 26px 30px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1E293B;
            margin: 0;
        }

        .kop {
            width: 100%;
            border-bottom: 2px solid #2563EB;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop .logo-box {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            background: #2563EB;
            color: #fff;
            text-align: center;
            line-height: 32px;
            font-size: 14px;
            font-weight: bold;
        }

        .kop .klinik-nama {
            font-size: 14px;
            font-weight: bold;
            color: #0F172A;
        }

        .kop .klinik-sub {
            font-size: 9px;
            color: #64748B;
        }

        .kop .doc-title {
            text-align: right;
            font-size: 12px;
            font-weight: bold;
            color: #2563EB;
        }

        .kop .doc-sub {
            text-align: right;
            font-size: 9px;
            color: #94A3B8;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .summary td {
            border: 1px solid #E2E8F0;
            border-radius: 4px;
            padding: 8px 10px;
            width: 25%;
        }

        .summary .label {
            font-size: 9px;
            color: #94A3B8;
            text-transform: uppercase;
        }

        .summary .value {
            font-size: 15px;
            font-weight: bold;
            color: #0F172A;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table th {
            background: #F8FAFC;
            text-align: left;
            font-size: 9px;
            color: #64748B;
            text-transform: uppercase;
            padding: 6px 7px;
            border-bottom: 1px solid #E2E8F0;
        }

        table.data-table td {
            padding: 6px 7px;
            font-size: 10px;
            border-bottom: 1px solid #F1F5F9;
            color: #1E293B;
        }

        .badge {
            padding: 2px 7px;
            border-radius: 8px;
            font-size: 9px;
            font-weight: bold;
        }

        .badge-selesai {
            background: #DCFCE7;
            color: #15803D;
        }

        .badge-proses {
            background: #FEF3C7;
            color: #B45309;
        }

        .badge-dibatalkan {
            background: #FEE2E2;
            color: #DC2626;
        }

        .footer {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #E2E8F0;
            font-size: 9px;
            color: #94A3B8;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="kop">
        <table>
            <tr>
                <td style="width:38px;">
                    <div class="logo-box">+</div>
                </td>
                <td>
                    <div class="klinik-nama">Klinik Sehat</div>
                    <div class="klinik-sub">Sistem Informasi Klinik</div>
                </td>
                <td>
                    <div class="doc-title">LAPORAN PENDAFTARAN</div>
                    <div class="doc-sub">
                        Periode {{ \Carbon\Carbon::parse($mulai)->translatedFormat('d MMM Y') }}
                        &ndash; {{ \Carbon\Carbon::parse($akhir)->translatedFormat('d MMM Y') }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Pendaftaran</div>
                <div class="value">{{ number_format($totalPendaftaran) }}</div>
            </td>
            <td>
                <div class="label">Selesai</div>
                <div class="value">{{ number_format($selesai) }}</div>
            </td>
            <td>
                <div class="label">Dalam Proses</div>
                <div class="value">{{ number_format($dalamProses) }}</div>
            </td>
            <td>
                <div class="label">Dibatalkan</div>
                <div class="value">{{ number_format($dibatalkan) }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:24px;">No</th>
                <th>No. Pendaftaran</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Layanan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendaftarans as $i => $p)
            @php
            $badgeClass = match($p->status_pendaftaran) {
            'selesai' => 'badge-selesai',
            'menunggu','diperiksa' => 'badge-proses',
            'dibatalkan' => 'badge-dibatalkan',
            default => 'badge-proses',
            };
            $statusText = match($p->status_pendaftaran) {
            'selesai' => 'Selesai',
            'menunggu','diperiksa' => 'Dalam Proses',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($p->status_pendaftaran),
            };
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nomor_antrian ?: '-' }}</td>
                <td>{{ $p->pasien->nama_lengkap ?? '-' }}</td>
                <td>dr. {{ $p->dokter->nama_lengkap ?? '-' }}</td>
                <td>{{ $p->dokter->spesialisasi ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_daftar)->translatedFormat('d MMM Y') }}</td>
                <td>{{ $p->jadwal->jam_mulai ?? '-' }}</td>
                <td><span class="badge {{ $badgeClass }}">{{ $statusText }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:#94A3B8;padding:20px;">Tidak ada data pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh Sistem Informasi Klinik Sehat pada {{ \Carbon\Carbon::now()->translatedFormat('d MMMM Y, H:i') }} WIB
    </div>

</body>

</html>