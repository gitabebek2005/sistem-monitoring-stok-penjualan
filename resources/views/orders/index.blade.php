@extends('layouts.app')

@section('page-title', 'Manajemen Pesanan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Pesanan</h4>
        <small class="text-muted">Kelola pesanan dari marketplace</small>
    </div>
    <div class="col-md-6 text-end">
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success" onclick="filterByStatus('all')">Semua</button>
            <button class="btn btn-outline-primary" onclick="filterByStatus('pending')">Pending</button>
            <button class="btn btn-outline-warning" onclick="filterByStatus('packing')">Packing</button>
            <button class="btn btn-outline-info" onclick="filterByStatus('shipped')">Diambil Kurir</button>
            <button class="btn btn-outline-success" onclick="filterByStatus('delivered')">Selesai</button>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="card-body">
        @if($orders->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status Pesanan</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><span class="badge bg-primary">{{ $order->invoice_number }}</span></td>
                        <td>{{ $order->sale_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->customer ? $order->customer->name : 'Walk-in' }}</td>
                        <td class="fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td>
                            @if($order->order_status == 'pending')
                                <span class="badge bg-secondary">Pending</span>
                            @elseif($order->order_status == 'packing')
                                <span class="badge bg-warning">Packing</span>
                            @elseif($order->order_status == 'shipped')
                                <span class="badge bg-info">Diambil Kurir</span>
                            @elseif($order->order_status == 'delivered')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($order->order_status == 'cancelled')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->order_status }}</span>
                            @endif
                        </td>
                        <td>
                            @if($order->status == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="showDeleteModal({{ $order->id }}, '{{ $order->invoice_number }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
        @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada pesanan</p>
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-trash-alt fa-4x text-danger"></i>
                </div>
                <p class="fs-5 mb-2">Apakah Anda yakin ingin menghapus pesanan ini?</p>
                <p class="text-muted mb-0">Invoice: <span id="deleteInvoiceNumber" class="fw-bold"></span></p>
                <p class="text-danger small mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan. Stok akan dikembalikan secara otomatis.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tidak
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fas fa-check me-2"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle me-2"></i>
                    Berhasil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <p class="fs-5 mb-0" id="successMessage">Pesanan berhasil dihapus!</p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal" onclick="window.location.href='{{ route('orders.index') }}'">
                    <i class="fas fa-thumbs-up me-2"></i>OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function filterByStatus(status) {
    window.location.href = '{{ route('orders.index') }}?status=' + status;
}

function showDeleteModal(orderId, invoiceNumber) {
    document.getElementById('deleteInvoiceNumber').textContent = invoiceNumber;
    document.getElementById('deleteForm').action = '{{ route('orders.destroy', ':id') }}'.replace(':id', orderId);
    
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Show success modal if session has success message
@if(session('success'))
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('successMessage').textContent = '{{ session('success') }}';
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
});
@endif
</script>
@endsection
