@extends('layouts.app')

@section('page-title', 'Detail Produk')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Detail Produk</h4>
        <small class="text-muted">Informasi lengkap produk {{ $product->name }}</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>
        <button type="button" class="btn btn-danger" onclick="showDeleteModal()">
            <i class="fas fa-trash"></i> Hapus
        </button>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Product Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Produk</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        @if($product->image)
                            <img src="{{ asset('storage/products/' . $product->image) }}"
                                 alt="{{ $product->name }}" class="img-fluid rounded mb-3"
                                 style="max-height: 200px; object-fit: contain;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3"
                                 style="width: 100%; height: 200px;">
                                <i class="fas fa-box fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="qr-code-display" style="padding: 10px; background: #ffffff; border: 2px solid #000000; border-radius: 8px; display: inline-block; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <div id="qrcode"></div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="downloadQRCode()">
                                <i class="fas fa-download me-1"></i> Download QR Code
                            </button>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>SKU:</strong></td>
                                <td><span class="badge bg-secondary">{{ $product->sku }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Nama Produk:</strong></td>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Deskripsi:</strong></td>
                                <td>{{ $product->description ?: 'Tidak ada deskripsi' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori:</strong></td>
                                <td>
                                    <span class="badge" style="background-color: {{ $product->category->color }};">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Satuan:</strong></td>
                                <td>{{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Beli:</strong></td>
                                <td class="text-danger">Rp {{ number_format($product->purchase_price, 0) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Harga Jual:</strong></td>
                                <td class="text-success">Rp {{ number_format($product->selling_price, 0) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Margin:</strong></td>
                                <td>
                                    @php
                                        $margin = $product->purchase_price > 0 ? 
                                            (($product->selling_price - $product->purchase_price) / $product->purchase_price * 100) : 0;
                                    @endphp
                                    <span class="badge bg-info">{{ number_format($margin, 2) }}%</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-warehouse"></i> Informasi Stok</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="{{ $product->current_stock <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                                {{ $product->current_stock }}
                            </h3>
                            <small class="text-muted">Stok Tersedia</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-warning">{{ $product->min_stock }}</h3>
                            <small class="text-muted">Stok Minimum</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-info">{{ $product->max_stock }}</h3>
                            <small class="text-muted">Stok Maksimum</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <h3 class="text-secondary">{{ $product->stock?->reserved ?? 0 }}</h3>
                            <small class="text-muted">Stok Dire reservasi</small>
                        </div>
                    </div>
                </div>
                
                @if($product->current_stock <= 0)
                    <div class="alert alert-danger mt-3">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Stok Habis!</strong> Produk ini tidak tersedia saat ini.
                    </div>
                @elseif($product->current_stock <= $product->min_stock)
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Stok Rendah!</strong> Segera lakukan restock untuk produk ini.
                    </div>
                @endif
            </div>
        </div>

        <!-- Stock Movements -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Pergerakan Stok</h5>
            </div>
            <div class="card-body">
                @if($product->stockMovements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Referensi</th>
                                    <th>Deskripsi</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->stockMovements as $movement)
                                    <tr>
                                        <td>{{ $movement->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if($movement->type == 'in')
                                                <span class="badge bg-success">Masuk</span>
                                            @elseif($movement->type == 'out')
                                                <span class="badge bg-danger">Keluar</span>
                                            @else
                                                <span class="badge bg-warning">Penyesuaian</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            @if($movement->type == 'in')
                                                <span class="text-success">+{{ $movement->quantity }}</span>
                                            @else
                                                <span class="text-danger">-{{ $movement->quantity }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->reference ?: '-' }}</td>
                                        <td>{{ $movement->description ?: '-' }}</td>
                                        <td>{{ $movement->user->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-history fa-2x mb-2"></i>
                        <p>Belum ada pergerakan stok untuk produk ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('stock.create') }}?product_id={{ $product->id }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Tambah Stok
                    </a>
                    @if($product->stock)
                    <a href="{{ route('stock.edit', $product->stock) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Sesuaikan Stok
                    </a>
                    @endif
                    <form action="{{ route('products.toggle-status', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-{{ $product->is_active ? 'secondary' : 'success' }}">
                            <i class="fas fa-{{ $product->is_active ? 'pause' : 'play' }}"></i>
                            {{ $product->is_active ? 'Non-aktifkan' : 'Aktifkan' }} Produk
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger" onclick="showDeleteModal()">
                        <i class="fas fa-trash"></i> Hapus Produk
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Terjual</small>
                    <div class="fw-bold">{{ $product->saleDetails()->sum('quantity') }} {{ $product->unit }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Transaksi</small>
                    <div class="fw-bold">{{ $product->saleDetails()->count() }} transaksi</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Penjualan</small>
                    <div class="fw-bold text-success">Rp {{ number_format($product->saleDetails()->sum('subtotal'), 0) }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Nilai Stok</small>
                    <div class="fw-bold text-info">Rp {{ number_format($product->current_stock * $product->purchase_price, 0) }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Sales -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-shopping-cart"></i> Penjualan Terkini</h6>
            </div>
            <div class="card-body">
                @php
                    $recentSales = $product->saleDetails()
                        ->with('sale.customer')
                        ->orderBy('created_at', 'desc')
                        ->limit(5)
                        ->get();
                @endphp
                
                @if($recentSales->count() > 0)
                    @foreach($recentSales as $saleDetail)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">{{ $saleDetail->created_at->diffForHumans() }}</small>
                                <small class="text-muted">{{ $saleDetail->quantity }} {{ $product->unit }}</small>
                            </div>
                            <div class="fw-bold">{{ $saleDetail->sale->customer?->name ?? 'Walk-in' }}</div>
                            <div class="text-success">Rp {{ number_format($saleDetail->subtotal, 0) }}</div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                        <p>Belum ada penjualan</p>
                    </div>
                @endif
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
                    <h6 class="mb-2">Apakah Anda yakin ingin menghapus produk ini?</h6>
                    <p class="text-muted mb-0">Produk: <strong>{{ $product->name }}</strong></p>
                    <p class="text-danger small mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Data penjualan terkait juga akan dihapus secara permanen.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tidak
                </button>
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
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
                <span id="successMessage">Produk berhasil dihapus!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<style>
.qr-code-display {
    padding: 10px;
    background: #ffffff;
    border: 2px solid #000000;
    border-radius: 8px;
    display: inline-block;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.qr-code-display #qrcode img {
    border-radius: 4px;
}
</style>
<script>
// Generate QR code on page load
document.addEventListener('DOMContentLoaded', function() {
    const qrData = {
        id: {{ $product->id }},
        sku: '{{ $product->sku }}',
        name: '{{ $product->name }}',
        price: {{ $product->selling_price }},
        url: window.location.href
    };

    const qrString = JSON.stringify(qrData);
    const qrContainer = document.getElementById('qrcode');

    QRCode.toCanvas(qrString, {
        width: 150,
        margin: 2,
        color: {
            dark: '#000000',
            light: '#ffffff'
        }
    }, function(error, canvas) {
        if (error) {
            console.error(error);
            return;
        }
        qrContainer.appendChild(canvas);
    });
});

// Download QR code
function downloadQRCode() {
    const canvas = document.querySelector('#qrcode canvas');
    if (canvas) {
        const link = document.createElement('a');
        link.download = 'qr-code-{{ $product->sku }}.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    }
}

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

// Auto-refresh stock information every 30 seconds
setInterval(() => {
    fetch('/api/stock/levels')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const currentProduct = data.data.find(p => p.id == {{ $product->id }});
                if (currentProduct) {
                    const stockElements = document.querySelectorAll('.stock-level');
                    stockElements.forEach(el => {
                        if (el.textContent != currentProduct.current_stock) {
                            el.textContent = currentProduct.current_stock;
                            el.style.transition = 'all 0.5s ease';
                            el.style.transform = 'scale(1.2)';
                            el.style.color = currentProduct.status === 'out' ? '#dc3545' : 
                                         (currentProduct.status === 'low' ? '#ffc107' : '#28a745');
                            
                            setTimeout(() => {
                                el.style.transform = 'scale(1)';
                            }, 500);
                        }
                    });
                }
            }
        })
        .catch(error => console.error('Error updating stock:', error));
}, 30000);
</script>
@endsection
