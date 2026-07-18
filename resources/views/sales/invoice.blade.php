<!DOCTYPE html>
<html>
<head>
    <title>Invoice - {{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
            background: #f5f5f5;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .invoice-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .invoice-header p {
            color: #666;
            font-size: 12px;
        }
        .invoice-number {
            text-align: right;
        }
        .invoice-number h2 {
            color: #333;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .invoice-info-section {
            width: 48%;
        }
        .invoice-info-section h3 {
            color: #333;
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .invoice-info-section p {
            margin: 5px 0;
            color: #555;
        }
        .invoice-info-section strong {
            color: #333;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th {
            background: #f8f9fa;
            color: #333;
            font-weight: bold;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #333;
        }
        .invoice-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .invoice-table .text-right {
            text-align: right;
        }
        .invoice-table .text-center {
            text-align: center;
        }
        .invoice-summary {
            margin-left: auto;
            width: 300px;
        }
        .invoice-summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .invoice-summary-row.total {
            font-weight: bold;
            font-size: 16px;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            margin-top: 10px;
            padding: 12px 0;
        }
        .invoice-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
        }
        .invoice-footer p {
            margin: 5px 0;
        }
        .no-print {
            text-align: center;
            margin-top: 20px;
            padding: 20px;
        }
        .no-print button {
            padding: 10px 20px;
            margin: 0 5px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
        }
        .no-print .btn-print {
            background: #007bff;
            color: white;
        }
        .no-print .btn-close {
            background: #6c757d;
            color: white;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                padding: 20px;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div>
                <h1>NETSOLUTIONS</h1>
                <p>Jl. Contoh No. 123, Jakarta</p>
                <p>Telp: (021) 1234567</p>
                <p>Email: info@netsolutions.com</p>
            </div>
            <div class="invoice-number">
                <h2>INVOICE</h2>
                <p>No: {{ $sale->invoice_number }}</p>
                <p>Tanggal: {{ $sale->sale_date->format('d F Y') }}</p>
            </div>
        </div>

        <div class="invoice-info">
            <div class="invoice-info-section">
                <h3>DITAGIHKAN KEPADA:</h3>
                @if($sale->customer)
                <p><strong>{{ $sale->customer->name }}</strong></p>
                <p>{{ $sale->customer->address }}</p>
                <p>Telp: {{ $sale->customer->phone }}</p>
                <p>Email: {{ $sale->customer->email }}</p>
                @else
                <p><strong>Walk-in Customer</strong></p>
                @endif
            </div>
            <div class="invoice-info-section">
                <h3>INFORMASI INVOICE:</h3>
                <p><strong>No. Invoice:</strong> {{ $sale->invoice_number }}</p>
                <p><strong>Tanggal:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
                <p><strong>Kasir:</strong> {{ $sale->user ? $sale->user->name : '-' }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($sale->payment_method) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($sale->status) }}</p>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Harga Satuan</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->saleDetails as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="invoice-summary">
            <div class="invoice-summary-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($sale->discount > 0)
            <div class="invoice-summary-row">
                <span>Diskon:</span>
                <span>-Rp {{ number_format($sale->discount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($sale->tax > 0)
            <div class="invoice-summary-row">
                <span>Pajak (PPN):</span>
                <span>Rp {{ number_format($sale->tax, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="invoice-summary-row total">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
            </div>
            <div class="invoice-summary-row">
                <span>Jumlah Dibayar:</span>
                <span>Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="invoice-summary-row">
                <span>Kembali:</span>
                <span>Rp {{ number_format($sale->change, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="invoice-footer">
            <p>Terima kasih atas kepercayaan Anda berbelanja di netsolutions</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan</p>
            <p>Invoice ini sah dan digunakan sebagai bukti pembayaran</p>
            <p>{{ $sale->sale_date->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-print">
            <i class="fas fa-print"></i> Cetak Invoice
        </button>
        <button onclick="window.close()" class="btn-close">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>
</body>
</html>
