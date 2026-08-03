<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengunjung - ExploreSantanaMekar</title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #263238;
            font-size: 10px;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        
        /* Kop Surat Resmi Style */
        .kop-surat {
            border-bottom: 3px double #263238;
            padding-bottom: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-header {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            color: #2E7D32;
            letter-spacing: 0.5px;
        }
        .kop-sub {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0 0 0;
            color: #263238;
        }
        .kop-desc {
            font-size: 8px;
            color: #546E7A;
            margin: 4px 0 0 0;
            font-style: italic;
        }

        /* Metadata */
        .meta-container {
            width: 100%;
            margin-bottom: 20px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .meta-label {
            font-weight: bold;
            color: #455A64;
            width: 90px;
        }
        .meta-value {
            color: #263238;
        }

        /* Main Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .data-table th {
            background-color: #2E7D32;
            color: #FFFFFF;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 8px 6px;
            border: 1px solid #1B5E20;
            text-align: left;
        }
        .data-table td {
            padding: 8px 6px;
            border: 1px solid #CFD8DC;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #F9FBF9;
        }
        .data-table tr:hover {
            background-color: #F1F8F1;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 6px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            text-align: center;
        }
        .badge-approved {
            background-color: #E8F5E9;
            color: #2E7D32;
            border: 1px solid #C8E6C9;
        }
        .badge-pending {
            background-color: #FFF8E1;
            color: #FF8F00;
            border: 1px solid #FFE082;
        }
        .badge-rejected {
            background-color: #FFEBEE;
            color: #C62828;
            border: 1px solid #FFCDD2;
        }
        .badge-expired {
            background-color: #ECEFF1;
            color: #37474F;
            border: 1px solid #CFD8DC;
        }

        /* Summary Boxes */
        .summary-box {
            background-color: #F7FAF7;
            border: 1px solid #C8E6C9;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            width: 250px;
            float: right;
        }
        .summary-row {
            margin: 4px 0;
            font-size: 10px;
        }
        .summary-label {
            font-weight: bold;
            color: #455A64;
            display: inline-block;
            width: 140px;
        }
        .summary-value {
            font-weight: bold;
            color: #2E7D32;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            height: 20px;
            text-align: center;
            font-size: 8px;
            color: #90A4AE;
            border-top: 1px solid #ECEFF1;
            padding-top: 5px;
        }
        
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <!-- Kop Surat Resmi -->
    <table style="width: 100%; border-collapse: collapse; border-bottom: 3px double #263238; padding-bottom: 12px; margin-bottom: 20px;">
        <tr>
            <td style="width: 15%; text-align: left; vertical-align: middle;">
                <img src="{{ public_path('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" style="height: 50px; width: auto;" alt="Logo Pemkab Tasikmalaya">
            </td>
            <td style="width: 70%; text-align: center; vertical-align: middle;">
                <h1 style="font-size: 14px; font-weight: bold; text-transform: uppercase; margin: 0; color: #2E7D32; letter-spacing: 0.5px;">PEMERINTAH KABUPATEN TASIKMALAYA</h1>
                <h2 style="font-size: 10px; font-weight: bold; text-transform: uppercase; margin: 2px 0 0 0; color: #263238;">DESA SANTANAMEKAR &bull; KECAMATAN CISAYONG</h2>
                <div style="font-size: 8px; color: #546E7A; margin: 4px 0 0 0; font-style: italic;">Sistem Informasi Smart Tourism - ExploreSantanaMekar | Laporan Operasional Kunjungan Wisata</div>
            </td>
            <td style="width: 15%; text-align: right; vertical-align: middle;">
                <img src="{{ public_path('storage/logo/BSI-Explore2026.png') }}" style="height: 50px; width: auto;" alt="Logo BSI Explore 2026">
            </td>
        </tr>
    </table>

    <!-- Judul Laporan -->
    <div style="text-align: center; margin-bottom: 20px;">
        <h3 style="margin: 0; text-transform: uppercase; font-size: 12px; font-weight: bold; color: #263238; letter-spacing: 0.5px;">LAPORAN OPERASIONAL KUNJUNGAN WISATA</h3>
    </div>

    <!-- Metadata Informasi Laporan -->
    <div class="meta-container">
        <table class="meta-table">
            <tr>
                <td class="meta-label">Periode Laporan</td>
                <td style="width: 10px;">:</td>
                <td class="meta-value">{{ $meta['period'] }}</td>
                <td class="meta-label" style="text-align: right; padding-right: 10px;">Tanggal Cetak</td>
                <td style="width: 10px;">:</td>
                <td class="meta-value">{{ $meta['print_date'] }}</td>
            </tr>
            <tr>
                <td class="meta-label">Destinasi</td>
                <td>:</td>
                <td class="meta-value">{{ $meta['destination'] }}</td>
                <td class="meta-label" style="text-align: right; padding-right: 10px;">Nama Petugas</td>
                <td>:</td>
                <td class="meta-value">{{ $meta['officer'] }}</td>
            </tr>
            <tr>
                <td class="meta-label">Status Tiket</td>
                <td>:</td>
                <td class="meta-value">{{ $meta['status'] }}</td>
                <td colspan="3"></td>
            </tr>
        </table>
    </div>

    <!-- Table Data -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">No</th>
                <th style="width: 100px;">No. Registrasi</th>
                <th>Nama Pengunjung</th>
                <th style="width: 100px;">Destinasi</th>
                <th style="width: 80px; text-align: center;">Tgl. Kunjungan</th>
                <th style="width: 50px; text-align: center;">Tiket</th>
                <th style="width: 70px; text-align: center;">Status</th>
                <th style="width: 100px;">Validator</th>
                <th style="width: 90px; text-align: center;">Waktu Validasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $index => $reg)
                <tr>
                    <td style="text-align: center; color: #546E7A;">{{ $index + 1 }}</td>
                    <td style="font-family: monospace; font-weight: bold; color: #37474F;">{{ $reg->registration_no }}</td>
                    <td style="font-weight: bold; color: #263238;">{{ $reg->visitor_name }}</td>
                    <td style="color: #455A64;">{{ $reg->tourismDestination->destination_name }}</td>
                    <td style="text-align: center; font-weight: bold;">{{ $reg->visit_date->format('d/m/Y') }}</td>
                    <td style="text-align: center; font-weight: bold; color: #263238;">{{ $reg->number_of_people }}</td>
                    <td style="text-align: center;">
                        <span class="badge badge-{{ $reg->status->value }}">
                            {{ $reg->status->value === 'approved' ? 'Check-in' : ($reg->status->value === 'pending' ? 'Menunggu' : ($reg->status->value === 'rejected' ? 'Batal' : 'Expired')) }}
                        </span>
                    </td>
                    <td style="color: #455A64;">{{ $reg->visitorValidation?->validatedBy?->name ?? '-' }}</td>
                    <td style="text-align: center; color: #546E7A;">
                        {{ $reg->visitorValidation?->created_at ? $reg->visitorValidation->created_at->format('d/m/Y H:i') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 20px; color: #90A4AE; font-style: italic;">
                        Tidak ada data operasional kunjungan untuk kriteria dan periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan Laporan -->
    <div class="summary-box">
        <div class="summary-row">
            <span class="summary-label">Total Registrasi:</span>
            <span class="summary-value" style="color: #263238;">{{ $meta['total_rows'] }}</span>
        </div>
        <div class="summary-row" style="border-top: 1px solid #C8E6C9; padding-top: 4px; margin-top: 4px;">
            <span class="summary-label">Total Check-in:</span>
            <span class="summary-value">{{ $meta['total_checkins'] }} registrasi</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Wisatawan Terverifikasi:</span>
            <span class="summary-value">{{ $meta['total_visitors'] }} orang</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Total Tiket Diajukan:</span>
            <span class="summary-value" style="color: #263238;">{{ $meta['total_requested_people'] }} orang</span>
        </div>
    </div>

    <div class="clear"></div>

    <!-- Footer Nomor Halaman -->
    <div class="footer">
        ExploreSantanaMekar &bull; Laporan generated oleh {{ $meta['officer'] }} pada {{ $meta['print_date'] }}
    </div>

</body>
</html>
