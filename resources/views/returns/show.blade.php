@extends('layouts.app')

@section('page-title', 'Detail Pengembalian Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Pengembalian Produk</h4>
        <small class="text-muted">Informasi lengkap pengembalian</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('returns.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-undo"></i> Informasi Pengembalian</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">ID Pengembalian</label>
                        <div class="fw-semibold">#{{ $productReturn->id }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Tanggal Pengajuan</label>
                        <div class="fw-semibold">{{ $productReturn->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Invoice Penjualan</label>
                        <div class="fw-semibold"><span class="badge bg-primary">{{ $productReturn->sale->invoice_number }}</span></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Pelanggan</label>
                        <div class="fw-semibold">{{ $productReturn->sale->customer ? $productReturn->sale->customer->name : 'Walk-in' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Produk</label>
                        <div class="fw-semibold">{{ $productReturn->product->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Jumlah</label>
                        <div class="fw-semibold">{{ $productReturn->quantity }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Jumlah Refund</label>
                        <div class="fw-semibold text-success">Rp {{ number_format($productReturn->refund_amount, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Tipe Refund</label>
                        <div class="fw-semibold">
                            @if($productReturn->refund_type == 'cash')
                                Tunai
                            @elseif($productReturn->refund_type == 'bank_transfer')
                                Transfer Bank
                            @elseif($productReturn->refund_type == 'store_credit')
                                Store Credit
                            @else
                                Penggantian Produk
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Alasan</label>
                        <div class="fw-semibold">{{ $productReturn->reason }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($productReturn->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($productReturn->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($productReturn->status == 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-info">Selesai</span>
                            @endif
                        </div>
                    </div>
                    @if($productReturn->notes)
                    <div class="col-12 mb-3">
                        <label class="text-muted small">Catatan</label>
                        <div class="fw-semibold">{{ $productReturn->notes }}</div>
                    </div>
                    @endif
                    @if($productReturn->processed_by)
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Diproses Oleh</label>
                        <div class="fw-semibold">{{ $productReturn->processedBy->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Waktu Proses</label>
                        <div class="fw-semibold">{{ $productReturn->processed_at->format('d/m/Y H:i') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-cog"></i> Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($productReturn->status == 'pending')
                    <form action="{{ route('returns.approve', $productReturn) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('Setujui pengembalian ini? Stok akan bertambah.')">
                            <i class="fas fa-check"></i> Setujui
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                    @endif
                    @if($productReturn->status == 'approved')
                    <form action="{{ route('returns.complete', $productReturn) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-info" onclick="return confirm('Selesaikan pengembalian ini?')">
                            <i class="fas fa-check-double"></i> Selesaikan
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($productReturn->status == 'pending')
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pengembalian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('returns.reject', $productReturn) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan</label>
                        <textarea name="rejection_reason" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
