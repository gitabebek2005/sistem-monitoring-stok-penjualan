<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Saat Ini</title>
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
        .status-habis {
            background: #ffebee;
            color: #c62828;
        }
        .status-rendah {
            background: #fff3e0;
            color: #ef6c00;
        }
        .status-tersedia {
            background: #e8f5e9;
            color: #2e7d32;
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
        <h1>Laporan Stok Saat Ini</h1>
        <p>Sistem Manajemen Toko</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Laporan:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Produk:</strong> {{ $stocks->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Stok Tersedia</th>
                <th>Satuan</th>
                <th>Min. Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stocks as $index => $stock)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $stock['sku'] }}</td>
                <td>{{ $stock['product_name'] }}</td>
                <td>{{ $stock['category'] }}</td>
                <td>{{ $stock['available'] }}</td>
                <td>{{ $stock['unit'] }}</td>
                <td>{{ $stock['min_stock'] }}</td>
                <td class="@if($stock['status'] == 'Habis') status-habis @elseif($stock['status'] == 'Stok Rendah') status-rendah @else status-tersedia @endif">
                    {{ $stock['status'] }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dihasilkan pada {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
