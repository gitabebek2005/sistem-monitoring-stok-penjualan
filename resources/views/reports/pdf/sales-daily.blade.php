<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Harian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan Harian</h1>
        <p>Sistem Manajemen Toko</p>
    </div>

    <div class="info">
        <p><strong>Tanggal:</strong> {{ date('d F Y', strtotime($date)) }}</p>
        <p><strong>Total Transaksi:</strong> {{ $count }}</p>
        <p><strong>Total Pendapatan:</strong> Rp {{ number_format($total, 0, ',', '.') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $index => $sale)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $sale->invoice_number ?? $sale->id }}</td>
                <td>{{ date('d/m/Y H:i', strtotime($sale->sale_date)) }}</td>
                <td>{{ $sale->customer->name ?? 'Umum' }}</td>
                <td>Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                <td>{{ ucfirst($sale->status ?? '-') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Grand Total: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="footer">
        <p>Laporan ini dihasilkan pada {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
