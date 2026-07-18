<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - {{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            padding: 5px;
            background: #fff;
            width: 280px;
            margin: 0 auto;
            line-height: 1.3;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 8px;
            border-bottom: 1px dashed #000;
            padding-bottom: 8px;
        }
        .receipt-header h1 {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .receipt-header p {
            font-size: 9px;
            margin: 1px 0;
        }
        .receipt-info {
            margin-bottom: 8px;
            font-size: 10px;
        }
        .receipt-info-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .receipt-divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .receipt-items {
            margin-bottom: 8px;
        }
        .receipt-item {
            margin: 4px 0;
        }
        .receipt-item-name {
            font-size: 10px;
            margin-bottom: 2px;
        }
        .receipt-item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
        }
        .receipt-item-sku {
            font-size: 9px;
            color: #666;
        }
        .receipt-summary {
            margin-bottom: 8px;
            font-size: 10px;
        }
        .receipt-summary-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .receipt-total {
            font-weight: bold;
            font-size: 12px;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
            margin: 8px 0;
        }
        .receipt-payment {
            margin-bottom: 8px;
            font-size: 10px;
        }
        .receipt-payment-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .receipt-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 9px;
            border-top: 1px dashed #000;
            padding-top: 8px;
        }
        .receipt-footer p {
            margin: 2px 0;
        }
        .barcode {
            text-align: center;
            margin: 10px 0;
            font-family: 'Libre Barcode 39', cursive;
            font-size: 24px;
            letter-spacing: 2px;
        }
        @media print {
            body {
                width: 100%;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <h1>INDOMARET</h1>
        <p>Jl. Contoh No. 123, Jakarta</p>
        <p>Telp: (021) 1234567</p>
    </div>

    <div class="receipt-info">
        <div class="receipt-info-row">
            <span>TGL: {{ $sale->sale_date->format('d/m/Y') }}</span>
            <span>JAM: {{ $sale->sale_date->format('H:i') }}</span>
        </div>
        <div class="receipt-info-row">
            <span>NO: {{ $sale->invoice_number }}</span>
            <span>KASIR: {{ $sale->user ? substr($sale->user->name, 0, 10) : '-' }}</span>
        </div>
        @if($sale->customer)
        <div class="receipt-info-row">
            <span>PLG: {{ substr($sale->customer->name, 0, 15) }}</span>
        </div>
        @endif
    </div>

    <div class="receipt-divider"></div>

    <div class="receipt-items">
        @foreach($sale->saleDetails as $item)
        <div class="receipt-item">
            <div class="receipt-item-name">{{ $item->product->name }}</div>
            <div class="receipt-item-sku">{{ $item->product->sku }}</div>
            <div class="receipt-item-detail">
                <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="receipt-divider"></div>

    <div class="receipt-summary">
        <div class="receipt-summary-row">
            <span>TOTAL</span>
            <span>{{ number_format($sale->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($sale->discount > 0)
        <div class="receipt-summary-row">
            <span>DISKON</span>
            <span>-{{ number_format($sale->discount, 0, ',', '.') }}</span>
        </div>
        @endif
        @if($sale->tax > 0)
        <div class="receipt-summary-row">
            <span>PPN</span>
            <span>{{ number_format($sale->tax, 0, ',', '.') }}</span>
        </div>
        @endif
    </div>

    <div class="receipt-total">
        <div class="receipt-summary-row">
            <span>TOTAL</span>
            <span>{{ number_format($sale->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="receipt-payment">
        <div class="receipt-payment-row">
            <span>{{ strtoupper($sale->payment_method) }}</span>
            <span>{{ number_format($sale->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="receipt-payment-row">
            <span>KEMBALI</span>
            <span>{{ number_format($sale->change, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="barcode">
        *{{ $sale->invoice_number }}*
    </div>

    <div class="receipt-footer">
        <p>TERIMA KASIH ATAS KUNJUNGAN ANDA</p>
        <p>BARANG YANG SUDAH DIBELI</p>
        <p>TIDAK DAPAT DITUKAR/DIKEMBALIKAN</p>
        <p>{{ $sale->sale_date->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; margin-left: 10px;">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>
</body>
</html>
