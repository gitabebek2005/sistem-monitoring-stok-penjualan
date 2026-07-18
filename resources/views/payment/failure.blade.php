@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">Pembayaran Gagal</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 80px;"></i>
                    </div>
                    
                    <h3 class="mb-3">Maaf, Pembayaran Gagal</h3>
                    <p class="lead">Terjadi kesalahan saat memproses pembayaran Anda.</p>
                    
                    <div class="alert alert-danger mt-4">
                        <h5>Detail Pesanan</h5>
                        <p><strong>Invoice:</strong> {{ $payment->sale->invoice_number }}</p>
                        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($payment->amount, 0) }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary">Kembali ke Marketplace</a>
                        <a href="{{ route('marketplace.cart') }}" class="btn btn-outline-primary ml-2">Coba Lagi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
