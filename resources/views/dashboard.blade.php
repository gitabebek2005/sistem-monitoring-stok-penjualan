@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Sistem Monitoring Stok & Penjualan Real-Time')

@section('content')
<!-- Skeleton Loading State -->
<div id="skeletonLoader" class="skeleton-overlay" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.9); z-index: 9999; display: flex; align-items: center; justify-content: center;">
    <div class="text-center">
        <div class="spinner-border text-success" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3 fw-500 text-muted">Memuat Dashboard...</p>
    </div>
</div>

<!-- Real-time Clock Widget -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, var(--primary-green), var(--dark-green));">
            <div class="card-body d-flex justify-content-between align-items-center text-white">
                <div>
                    <h4 class="mb-0 fw-bold" id="currentTime">--:--:--</h4>
                    <small class="opacity-75" id="currentDate">Loading...</small>
                </div>
                <div class="text-end">
                    <div class="d-flex align-items-center gap-2">
                        <div class="real-time-indicator"></div>
                        <small class="fw-500">Live Dashboard</small>
                    </div>
                    <small class="opacity-75">{{ Auth::user()->name }}</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Statistics Cards with Animated Counters -->
<div class="row mb-4">
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #28a745, #20c997); color: white;">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-value animated-counter" data-target="{{ $totalProducts }}">0</div>
                <div class="stat-label">Total Produk</div>
                <div class="mt-2">
                    <small class="text-success fw-500">
                        <i class="fas fa-check-circle"></i> {{ $activeProducts }} Aktif
                    </small>
                </div>
                <div class="stat-change {{ $salesGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $salesGrowth >= 0 ? 'up' : 'down' }}"></i> {{ number_format($salesGrowth, 1) }}%
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #17a2b8, #6f42c1); color: white;">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="stat-value animated-counter" data-target="{{ $totalStock }}">0</div>
                <div class="stat-label">Total Stok</div>
                <div class="mt-2">
                    <small class="text-info fw-500">
                        <i class="fas fa-dollar-sign"></i> Rp {{ number_format($stockValue, 0) }}
                    </small>
                </div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 8%
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107, #fd7e14); color: white;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value animated-counter" data-target="{{ $lowStockProducts }}">0</div>
                <div class="stat-label">Stok Rendah</div>
                <div class="mt-2">
                    <small class="text-warning fw-500">
                        <i class="fas fa-clock"></i> Perlu restock
                    </small>
                </div>
                <div class="stat-change {{ $lowStockProducts > 0 ? 'negative' : 'positive' }}">
                    <i class="fas fa-arrow-{{ $lowStockProducts > 0 ? 'up' : 'down' }}"></i> {{ $lowStockProducts > 0 ? 'Alert' : 'OK' }}
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="stat-icon" style="background: linear-gradient(135deg, #007bff, #6610f2); color: white;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value animated-counter" data-target="{{ $todaySales }}">0</div>
                <div class="stat-label">Penjualan Hari Ini</div>
                <div class="mt-2">
                    <small class="text-primary fw-500">
                        <i class="fas fa-dollar-sign"></i> Rp {{ number_format($todayRevenue, 0) }}
                    </small>
                </div>
                <div class="stat-change {{ $revenueGrowth >= 0 ? 'positive' : 'negative' }}">
                    <i class="fas fa-arrow-{{ $revenueGrowth >= 0 ? 'up' : 'down' }}"></i> {{ number_format($revenueGrowth, 1) }}%
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Panel -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body">
                <h6 class="mb-3 fw-bold"><i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('products.create') }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-plus me-1"></i> Tambah Produk
                    </a>
                    <a href="{{ route('sales.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-shopping-cart me-1"></i> Buat Penjualan
                    </a>
                    <a href="{{ route('stock.create') }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-warehouse me-1"></i> Restock Stok
                    </a>
                    <a href="{{ route('customers.create') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-user-plus me-1"></i> Tambah Pelanggan
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-chart-bar me-1"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Sales Chart -->
    <div class="col-xl-8 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Tren Penjualan 7 Hari Terakhir
                    </h5>
                    <p class="text-muted mb-0">Grafik penjualan dan pendapatan</p>
                </div>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary active">7 Hari</button>
                    <button class="btn btn-outline-primary">30 Hari</button>
                </div>
            </div>
            <div style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Activity Feed -->
    <div class="col-xl-4 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-bell text-warning me-2"></i>
                        Aktivitas Terkini
                    </h5>
                    <p class="text-muted mb-0">Live activity feed</p>
                </div>
                <span class="badge badge-success-custom">Live</span>
            </div>
            <div style="max-height: 300px; overflow-y: auto;">
                @if($activities->count() > 0)
                    <div class="activity-feed">
                        @foreach($activities as $activity)
                        <div class="activity-item d-flex gap-3 mb-3 p-2 rounded hover-bg">
                            <div class="activity-icon flex-shrink-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; background: rgba(var(--bs-{{ $activity['color'] }}-rgb), 0.1);">
                                    <i class="fas {{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
                                </div>
                            </div>
                            <div class="activity-content flex-grow-1">
                                <div class="fw-600 small">{{ $activity['title'] }}</div>
                                <div class="text-muted small">{{ $activity['description'] }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <i class="fas fa-clock me-1"></i>{{ $activity['time'] }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                        <p class="text-muted small">Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Tables Row -->
<div class="row">
    <!-- Low Stock Alerts -->
    <div class="col-xl-6 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Alert Stok Rendah
                    </h5>
                    <p class="text-muted mb-0">Produk yang perlu segera di-restock</p>
                </div>
                <span class="badge badge-warning-custom">{{ $lowStockProducts }} Produk</span>
            </div>
            
            @if($lowStockItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>SKU</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems->take(5) as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                            <div>
                                                <div class="fw-600">{{ $item->name }}</div>
                                                <small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->sku }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold {{ $item->current_stock <= 0 ? 'text-danger' : 'text-warning' }}">
                                            {{ $item->current_stock }}
                                        </div>
                                        <small class="text-muted">/ {{ $item->min_stock }}</small>
                                    </td>
                                    <td>
                                        @if($item->current_stock <= 0)
                                            <span class="badge badge-danger-custom">Habis</span>
                                        @else
                                            <span class="badge badge-warning-custom">Rendah</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary-custom" onclick="showRestockModal({{ $item->id }})">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="text-success fw-600">Semua stok aman!</p>
                    <small class="text-muted">Tidak ada produk yang memerlukan perhatian</small>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Recent Sales -->
    <div class="col-xl-6 mb-4">
        <div class="chart-container">
            <div class="chart-header">
                <div>
                    <h5 class="chart-title mb-1">
                        <i class="fas fa-shopping-cart text-primary me-2"></i>
                        Penjualan Terkini
                    </h5>
                    <p class="text-muted mb-0">Transaksi penjualan terbaru</p>
                </div>
                <span class="badge badge-success-custom">Live</span>
            </div>
            
            @if($recentSales->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSales->take(5) as $sale)
                                <tr>
                                    <td>
                                        <div class="fw-600 text-primary">{{ $sale->invoice_number }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-500">{{ $sale->customer->name }}</div>
                                        <small class="text-muted">{{ $sale->customer->email }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-500">{{ $sale->sale_date->format('d M Y') }}</div>
                                        <small class="text-muted">{{ $sale->sale_date->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-700 text-success">Rp {{ number_format($sale->total, 0) }}</div>
                                    </td>
                                    <td>
                                        @if($sale->status === 'paid')
                                            <span class="badge badge-success-custom">Lunas</span>
                                        @else
                                            <span class="badge badge-warning-custom">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada penjualan hari ini</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Notifications Toast Container -->
<div id="notificationsContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1050; max-width: 350px;"></div>

@endsection

@section('scripts')
<script>
// Hide skeleton loader when page is ready
window.addEventListener('load', function() {
    const skeletonLoader = document.getElementById('skeletonLoader');
    if (skeletonLoader) {
        setTimeout(() => {
            skeletonLoader.style.transition = 'opacity 0.5s ease';
            skeletonLoader.style.opacity = '0';
            setTimeout(() => {
                skeletonLoader.style.display = 'none';
            }, 500);
        }, 300);
    }
});

// Real-time Clock
function updateClock() {
    const now = new Date();
    const timeElement = document.getElementById('currentTime');
    const dateElement = document.getElementById('currentDate');
    
    if (timeElement) {
        timeElement.textContent = now.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit' 
        });
    }
    
    if (dateElement) {
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        dateElement.textContent = now.toLocaleDateString('id-ID', options);
    }
}

// Update clock every second
setInterval(updateClock, 1000);
updateClock();

// Animated Counters
function animateCounters() {
    const counters = document.querySelectorAll('.animated-counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const step = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        updateCounter();
    });
}

// Start animated counters after skeleton loader
setTimeout(animateCounters, 500);

// Sales Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
const salesData = @json($salesChart);

const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: salesData.map(item => item.date),
        datasets: [{
            label: 'Penjualan',
            data: salesData.map(item => item.sales),
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y'
        }, {
            label: 'Pendapatan (Rp)',
            data: salesData.map(item => item.revenue),
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.dataset.yAxisID === 'y1') {
                            label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                        } else {
                            label += context.raw;
                        }
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Jumlah Penjualan'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Pendapatan (Rp)'
                },
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});

// Show notification toast
function showNotification(title, message, type = 'info') {
    const container = document.getElementById('notificationsContainer');
    const toastId = 'toast-' + Date.now();
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : 'info'} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <strong class="me-2">${title}</strong>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 5000
    });
    
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', () => {
        toastElement.remove();
    });
}

// Restock modal function
function showRestockModal(productId) {
    // Implement restock modal functionality
    console.log('Show restock modal for product:', productId);
}

// Initialize tooltips
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
});

// Add hover effect for activity items
const style = document.createElement('style');
style.textContent = `
    .hover-bg:hover {
        background-color: rgba(0, 123, 255, 0.05);
        transition: background-color 0.3s ease;
    }
    
    .activity-feed {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }
    
    .activity-feed::-webkit-scrollbar {
        width: 6px;
    }
    
    .activity-feed::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    
    .activity-feed::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 3px;
    }
`;
document.head.appendChild(style);
</script>
@endsection
