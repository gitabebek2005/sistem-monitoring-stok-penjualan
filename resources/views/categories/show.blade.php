@extends('layouts.app')

@section('page-title', 'Detail Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Kategori</h4>
        <small class="text-muted">Informasi lengkap kategori</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Kategori</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Nama</label>
                        <div class="fw-semibold">{{ $category->name }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Warna</label>
                        <div class="d-flex align-items-center">
                            <div style="width: 30px; height: 30px; background: {{ $category->color }}; border-radius: 6px;"></div>
                            <span class="ms-2 fw-semibold">{{ $category->color }}</span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Jumlah Produk</label>
                        <div class="fw-semibold">{{ $category->products->count() }} Produk</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Deskripsi</label>
                        <div>{{ $category->description ?? 'Tidak ada deskripsi' }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-box"></i> Produk dalam Kategori</h6>
            </div>
            <div class="card-body">
                @if($category->products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Harga Jual</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($category->products as $product)
                            <tr>
                                <td><small>{{ $product->sku }}</small></td>
                                <td>{{ $product->name }}</td>
                                <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock ? $product->stock->available : 0 }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Non-aktif</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-3">Belum ada produk dalam kategori ini</p>
                @endif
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
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Kategori
                    </a>
                    <button type="button" class="btn btn-danger w-100" onclick="showDeleteModal()">
                        <i class="fas fa-trash"></i> Hapus Kategori
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-trash-alt fa-4x text-danger mb-3"></i>
                    <h6 class="mb-2">Apakah Anda yakin ingin menghapus kategori ini?</h6>
                    <p class="text-muted mb-0">Kategori: <strong>{{ $category->name }}</strong></p>
                    <p class="text-muted mb-0">Jumlah Produk: <strong>{{ $category->products->count() }}</strong></p>
                    <p class="text-danger small mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Semua produk dalam kategori ini juga akan dihapus secara permanen.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tidak
                </button>
                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>
                <span id="successMessage">Kategori berhasil dihapus!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Show delete confirmation modal
function showDeleteModal() {
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

// Show success toast
function showSuccessToast(message) {
    document.getElementById('successMessage').textContent = message;
    const successToast = new bootstrap.Toast(document.getElementById('successToast'));
    successToast.show();
}

// Check for success message from backend and show toast
@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        showSuccessToast('{{ session('success') }}');
    });
@endif
</script>
@endsection
