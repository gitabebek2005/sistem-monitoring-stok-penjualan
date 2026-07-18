@extends('layouts.app')

@section('page-title', 'Edit Pesanan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h4 class="mb-0">Edit Pesanan</h4>
        <small class="text-muted">Edit pesanan {{ $order->invoice_number }}</small>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Terjadi Kesalahan:</strong>
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form action="{{ route('orders.update', $order) }}" method="POST" id="orderForm">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-shopping-basket"></i> Produk</h6>
                </div>
                <div class="card-body">
                    <div id="orderItems">
                        <!-- Items will be added here dynamically -->
                    </div>
                    <button type="button" class="btn btn-outline-success btn-sm mt-2" onclick="addOrderItem()">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Pesanan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Invoice</label>
                        <input type="text" class="form-control" value="{{ $order->invoice_number }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                        <select class="form-select @error('customer_id') is-invalid @enderror" name="customer_id" required>
                            <option value="">Pilih Pelanggan</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $order->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" name="payment_method" required>
                            <option value="cash" {{ $order->payment_method == 'cash' ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ $order->payment_method == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="credit" {{ $order->payment_method == 'credit' ? 'selected' : '' }}>Kredit</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               name="phone" value="{{ $order->phone ?? '' }}" placeholder="Nomor telepon pelanggan">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                  name="shipping_address" rows="3" placeholder="Alamat pengiriman">{{ $order->shipping_address ?? '' }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span id="subtotal">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak (0%):</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon (0%):</span>
                        <span>Rp 0</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total:</span>
                        <span class="fw-bold text-success fs-5" id="total">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-save"></i> Update Pesanan
                    </button>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
let itemCount = 0;
const products = @json($products);
const existingItems = @json($order->saleDetails);

function addOrderItem(existingItem = null) {
    itemCount++;
    const productId = existingItem ? existingItem.product_id : '';
    const quantity = existingItem ? existingItem.quantity : 1;
    
    const html = `
        <div class="order-item row mb-3 p-3 border rounded" id="item-${itemCount}">
            <div class="col-md-5">
                <label class="form-label">Produk</label>
                <select class="form-select product-select" name="items[${itemCount}][product_id]" required onchange="updatePrice(${itemCount})">
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock ? $product->stock->available : 0 }}" ${productId == {{ $product->id }} ? 'selected' : ''}>
                            {{ $product->name }} - Rp {{ number_format($product->selling_price, 0, ',', '.') }} (Stok: {{ $product->stock ? $product->stock->available : 0 }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control quantity-input" name="items[${itemCount}][quantity]" 
                       value="${quantity}" min="1" required onchange="updateTotal()">
            </div>
            <div class="col-md-3">
                <label class="form-label">Subtotal</label>
                <input type="text" class="form-control subtotal-input" readonly value="Rp 0">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <button type="button" class="btn btn-danger btn-sm w-100" onclick="removeOrderItem(${itemCount})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    document.getElementById('orderItems').insertAdjacentHTML('beforeend', html);
    
    // Update price if existing item
    if (existingItem) {
        updatePrice(itemCount);
    }
}

function removeOrderItem(id) {
    document.getElementById(`item-${id}`).remove();
    updateTotal();
}

function updatePrice(id) {
    const select = document.querySelector(`#item-${id} .product-select`);
    const price = select.options[select.selectedIndex].getAttribute('data-price');
    const quantity = document.querySelector(`#item-${id} .quantity-input`).value;
    const subtotal = price * quantity;
    document.querySelector(`#item-${id} .subtotal-input`).value = 'Rp ' + number_format(subtotal);
    updateTotal();
}

function updateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.order-item').forEach(item => {
        const select = item.querySelector('.product-select');
        const quantity = item.querySelector('.quantity-input').value;
        if (select.value) {
            const price = select.options[select.selectedIndex].getAttribute('data-price');
            subtotal += price * quantity;
        }
    });
    
    document.getElementById('subtotal').textContent = 'Rp ' + number_format(subtotal);
    document.getElementById('total').textContent = 'Rp ' + number_format(subtotal);
}

function number_format(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Load existing items
existingItems.forEach(item => {
    addOrderItem(item);
});

// Add first item if no existing items
if (existingItems.length === 0) {
    addOrderItem();
}
</script>
@endsection
