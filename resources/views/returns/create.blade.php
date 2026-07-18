@extends('layouts.app')

@section('page-title', 'Buat Pengembalian Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Buat Pengembalian Produk</h4>
        <small class="text-muted">Form pengembalian produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-undo"></i> Form Pengembalian</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Informasi Penjualan:</strong> Invoice {{ $sale->invoice_number }} - {{ $sale->customer ? $sale->customer->name : 'Walk-in' }}
                </div>
                
                <div class="alert alert-secondary">
                    <strong>Produk:</strong> {{ $saleDetail->product->name }}<br>
                    <strong>Dibeli:</strong> {{ $saleDetail->quantity }}<br>
                    <strong>Bisa Dikembalikan:</strong> {{ $availableToReturn }}
                </div>

                <form action="{{ route('returns.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                    <input type="hidden" name="sale_detail_id" value="{{ $saleDetail->id }}">
                    <input type="hidden" name="product_id" value="{{ $saleDetail->product->id }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pengembalian</label>
                        <input type="number" name="quantity" class="form-control" min="1" max="{{ $availableToReturn }}" required>
                        <small class="text-muted">Maksimal: {{ $availableToReturn }}</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Refund (Rp)</label>
                        <input type="number" name="refund_amount" class="form-control" min="0" step="0.01" value="{{ $saleDetail->unit_price }}" required>
                        <small class="text-muted">Harga satuan: Rp {{ number_format($saleDetail->unit_price, 0, ',', '.') }}</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alasan Pengembalian</label>
                        <select name="reason" class="form-select" required>
                            <option value="">Pilih Alasan</option>
                            <option value="Produk rusak">Produk rusak</option>
                            <option value="Produk tidak sesuai">Produk tidak sesuai</option>
                            <option value="Kualitas buruk">Kualitas buruk</option>
                            <option value="Salah pesanan">Salah pesanan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipe Refund</label>
                        <select name="refund_type" class="form-select" required>
                            <option value="cash">Tunai</option>
                            <option value="bank_transfer">Transfer Bank</option>
                            <option value="store_credit">Store Credit</option>
                            <option value="replacement">Penggantian Produk</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengembalian
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
