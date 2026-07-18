@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Pembayaran Pending</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-clock text-warning" style="font-size: 80px;"></i>
                    </div>
                    
                    <h3 class="mb-3">Pembayaran Menunggu</h3>
                    <p class="lead">Pembayaran Anda sedang diproses. Silakan selesaikan pembayaran sesuai metode yang dipilih.</p>
                    
                    <div class="alert alert-warning mt-4">
                        <h5>Detail Pesanan</h5>
                        <p><strong>Invoice:</strong> {{ $payment->sale->invoice_number }}</p>
                        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($payment->amount, 0) }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
                        <p><strong>Kadaluarsa:</strong> {{ $payment->expired_at ? $payment->expired_at->format('d M Y H:i') : '-' }}</p>
                    </div>
                    
                    @if($payment->payment_code)
                    <div class="alert alert-info">
                        <h5>Kode Pembayaran</h5>
                        <p class="mb-0"><strong>{{ $payment->payment_code }}</strong></p>
                    </div>
                    @endif
                    
                    <div class="mt-4">
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary">Kembali ke Marketplace</a>
                        <button onclick="location.reload()" class="btn btn-outline-primary ml-2">Cek Status</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
