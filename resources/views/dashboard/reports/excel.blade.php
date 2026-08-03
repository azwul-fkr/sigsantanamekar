<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style>
        /* Top Headers */
        .kop-header {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            font-weight: bold;
            color: #1B5E20;
            text-align: center;
        }
        .kop-sub {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 10px;
            font-weight: bold;
            color: #263238;
            text-align: center;
        }
        
        /* Information Table */
        .info-label {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            font-weight: bold;
            color: #455A64;
        }
        .info-val {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            color: #263238;
        }

        /* Main Data Table */
        .table-head {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            font-weight: bold;
            color: #FFFFFF;
            background-color: #2E7D32;
            text-align: center;
            border: 0.5pt solid #1B5E20;
        }
        .cell-data {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            color: #263238;
            border: 0.5pt solid #CFD8DC;
            vertical-align: middle;
        }
        .cell-mono {
            font-family: 'Consolas', 'Courier New', monospace;
            font-weight: bold;
            text-align: center;
        }
        .cell-center {
            text-align: center;
        }
        .cell-right {
            text-align: right;
        }
        .cell-bold {
            font-weight: bold;
        }
        
        /* Summary Box */
        .summary-label {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            font-weight: bold;
            background-color: #E8F5E9;
            border: 0.5pt solid #C8E6C9;
            text-align: right;
        }
        .summary-val {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 9px;
            font-weight: bold;
            color: #2E7D32;
            background-color: #E8F5E9;
            border: 0.5pt solid #C8E6C9;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Kop Surat Resmi -->
    <table>
        <tr>
            <td colspan="9" style="text-align: center; height: 60px; vertical-align: middle;">
                <img src="{{ asset('storage/logo/Seal_of_Tasikmalaya_Regency.svg.webp') }}" style="height: 40px;" alt="Logo Pemkab Tasikmalaya">
                &nbsp;&nbsp;
                <img src="{{ asset('storage/logo/BSI-Explore2026.png') }}" style="height: 40px;" alt="Logo BSI Explore 2026">
            </td>
        </tr>
        <tr>
            <td colspan="9" class="kop-header">PEMERINTAH KABUPATEN TASIKMALAYA</td>
        </tr>
        <tr>
            <td colspan="9" class="kop-sub">DESA SANTANAMEKAR &bull; KECAMATAN CISAYONG</td>
        </tr>
        <tr>
            <td colspan="9" class="kop-sub" style="font-weight: normal; color: #607D8B;">Laporan generated oleh: {{ $meta['officer'] }} pada {{ $meta['print_date'] }}</td>
        </tr>
        <tr><td colspan="9"></td></tr>
    </table>

    <!-- Metadata Informasi Laporan -->
    <table>
        <tr>
            <td class="info-label" colspan="2">Periode Laporan</td>
            <td class="info-val" colspan="2">: {{ $meta['period'] }}</td>
            <td class="info-label" colspan="2">Tanggal Cetak</td>
            <td class="info-val" colspan="3">: {{ $meta['print_date'] }}</td>
        </tr>
        <tr>
            <td class="info-label" colspan="2">Destinasi</td>
            <td class="info-val" colspan="2">: {{ $meta['destination'] }}</td>
            <td class="info-label" colspan="2">Petugas Pengunduh</td>
            <td class="info-val" colspan="3">: {{ $meta['officer'] }}</td>
        </tr>
        <tr>
            <td class="info-label" colspan="2">Status Tiket</td>
            <td class="info-val" colspan="2">: {{ $meta['status'] }}</td>
            <td colspan="5"></td>
        </tr>
        <tr><td colspan="9"></td></tr>
    </table>

    <!-- Main Datatable -->
    <table>
        <thead>
            <tr>
                <th class="table-head" style="width: 50px;">No</th>
                <th class="table-head" style="width: 150px;">No. Registrasi</th>
                <th class="table-head" style="width: 200px;">Nama Pengunjung</th>
                <th class="table-head" style="width: 180px;">Destinasi</th>
                <th class="table-head" style="width: 110px;">Tanggal Kunjungan</th>
                <th class="table-head" style="width: 80px;">Jumlah Tiket</th>
                <th class="table-head" style="width: 100px;">Status</th>
                <th class="table-head" style="width: 150px;">Validator</th>
                <th class="table-head" style="width: 130px;">Waktu Validasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($registrations as $index => $reg)
                <tr>
                    <td class="cell-data cell-center" style="color: #546E7A;">{{ $index + 1 }}</td>
                    <td class="cell-data cell-mono">{{ $reg->registration_no }}</td>
                    <td class="cell-data cell-bold">{{ $reg->visitor_name }}</td>
                    <td class="cell-data">{{ $reg->tourismDestination->destination_name }}</td>
                    <td class="cell-data cell-center">{{ $reg->visit_date->format('Y-m-d') }}</td>
                    <td class="cell-data cell-center cell-bold">{{ $reg->number_of_people }}</td>
                    <td class="cell-data cell-center cell-bold" 
                        style="color: {{ $reg->status->value === 'approved' ? '#2E7D32' : ($reg->status->value === 'pending' ? '#FF8F00' : '#C62828') }}">
                        {{ $reg->status->value === 'approved' ? 'Check-in' : ($reg->status->value === 'pending' ? 'Menunggu' : ($reg->status->value === 'rejected' ? 'Batal' : 'Expired')) }}
                    </td>
                    <td class="cell-data">{{ $reg->visitorValidation?->validatedBy?->name ?? '-' }}</td>
                    <td class="cell-data cell-center" style="color: #546E7A;">
                        {{ $reg->visitorValidation?->created_at ? $reg->visitorValidation->created_at->format('Y-m-d H:i') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="cell-data cell-center" style="padding: 15px; color: #90A4AE; font-style: italic;">
                        Tidak ada data kunjungan.
                    </td>
                </tr>
            @endforelse
            
            <!-- Summary Row -->
            @if($registrations->isNotEmpty())
                <tr>
                    <td colspan="5" class="summary-label">TOTAL REGISTRASI:</td>
                    <td class="summary-val">{{ $meta['total_rows'] }}</td>
                    <td colspan="3" class="summary-label"></td>
                </tr>
                <tr>
                    <td colspan="5" class="summary-label">TOTAL CHECK-IN:</td>
                    <td class="summary-val">{{ $meta['total_checkins'] }} registrasi</td>
                    <td colspan="3" class="summary-label"></td>
                </tr>
                <tr>
                    <td colspan="5" class="summary-label">WISATAWAN TERVERIFIKASI:</td>
                    <td class="summary-val">{{ $meta['total_visitors'] }} orang</td>
                    <td colspan="3" class="summary-label"></td>
                </tr>
                <tr>
                    <td colspan="5" class="summary-label">TOTAL TIKET DIAJUKAN:</td>
                    <td class="summary-val">{{ $meta['total_requested_people'] }} orang</td>
                    <td colspan="3" class="summary-label"></td>
                </tr>
            @endif
        </tbody>
    </table>

</body>
</html>
