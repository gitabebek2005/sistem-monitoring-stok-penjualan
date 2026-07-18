@extends('layouts.app')

@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Daftar Kategori</h4>
        <small class="text-muted">Kelola kategori produk</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('categories.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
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
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Warna</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $category->name }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div style="width: 30px; height: 30px; background: {{ $category->color }}; border-radius: 6px;"></div>
                                <span class="ms-2 text-muted">{{ $category->color }}</span>
                            </div>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $category->products_count }} Produk</span>
                        </td>
                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="tooltip" title="Hapus"
                                        onclick="showDeleteModal({{ $category->id }}, '{{ $category->name }}', {{ $category->products_count }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
        @else
        <div class="text-center py-5">
            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada kategori</p>
            <a href="{{ route('categories.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus"></i> Tambah Kategori Pertama
            </a>
        </div>
        @endif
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
                    <p class="text-muted mb-0" id="deleteCategoryName">Kategori: <strong></strong></p>
                    <p class="text-muted mb-0" id="deleteProductCount">Jumlah Produk: <strong></strong></p>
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
                <form id="deleteForm" method="POST" class="d-inline">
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
function showDeleteModal(categoryId, categoryName, productCount) {
    document.getElementById('deleteCategoryName').innerHTML = `Kategori: <strong>${categoryName}</strong>`;
    document.getElementById('deleteProductCount').innerHTML = `Jumlah Produk: <strong>${productCount}</strong>`;
    document.getElementById('deleteForm').action = `{{ route('categories.destroy', ':id') }}`.replace(':id', categoryId);
    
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
