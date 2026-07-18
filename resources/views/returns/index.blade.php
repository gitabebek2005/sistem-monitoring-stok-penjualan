@extends('layouts.app')

@section('page-title', 'Pengembalian Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Pengembalian Produk</h4>
        <small class="text-muted">Kelola pengembalian produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Penjualan
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-undo"></i> Daftar Pengembalian</h6>
    </div>
    <div class="card-body">
        @if($returns->count() > 0)
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Refund</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($returns as $return)
                    <tr>
                        <td>#{{ $return->id }}</td>
                        <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $return->sale->invoice_number }}</td>
                        <td>{{ $return->sale->customer ? $return->sale->customer->name : 'Walk-in' }}</td>
                        <td>{{ $return->product->name }}</td>
                        <td>{{ $return->quantity }}</td>
                        <td>Rp {{ number_format($return->refund_amount, 0, ',', '.') }}</td>
                        <td>
                            @if($return->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($return->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($return->status == 'rejected')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-info">Selesai</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('returns.show', $return) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($return->status == 'pending')
                                <form action="{{ route('returns.approve', $return) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success" onclick="return confirm('Setujui pengembalian ini?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $return->id }}">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                                @if($return->status == 'approved')
                                <form action="{{ route('returns.complete', $return) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info" onclick="return confirm('Selesaikan pengembalian ini?')">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted text-center py-3">Belum ada pengembalian produk</p>
        @endif
    </div>
</div>

<!-- Reject Modals -->
@foreach($returns as $return)
@if($return->status == 'pending')
<div class="modal fade" id="rejectModal{{ $return->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pengembalian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('returns.reject', $return) }}" method="POST">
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
@endforeach
@endsection
