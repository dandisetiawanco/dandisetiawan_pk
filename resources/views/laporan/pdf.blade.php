<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Karyawan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #0d6efd;
            font-size: 22px;
        }
        .header p {
            margin: 5px 0 0;
            color: #666666;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #0d6efd;
            color: #ffffff;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e9ecef;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            background-color: #e8f4fd !important;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #999999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Karyawan</h2>
        <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="50">No</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th class="text-right">Gaji</th>
            </tr>
        </thead>
        <tbody>
            @php $totalGaji = 0; @endphp
            @forelse($karyawan as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $k->Nama }}</td>
                    <td>{{ \Carbon\Carbon::parse($k->Tgl_Lahir)->format('d F Y') }}</td>
                    <td class="text-right">Rp {{ number_format($k->Gaji, 0, ',', '.') }}</td>
                </tr>
                @php $totalGaji += $k->Gaji; @endphp
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data karyawan</td>
                </tr>
            @endforelse
        </tbody>
        @if($karyawan->count() > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">Total Gaji:</td>
                <td class="text-right">Rp {{ number_format($totalGaji, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Total Karyawan: {{ $karyawan->count() }} orang</p>
    </div>
</body>
</html>
