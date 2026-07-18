@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Pembayaran Berhasil</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>
                    
                    <h3 class="mb-3">Terima Kasih!</h3>
                    <p class="lead">Pembayaran Anda telah berhasil diproses.</p>
                    
                    <div class="alert alert-success mt-4">
                        <h5>Detail Pesanan</h5>
                        <p><strong>Invoice:</strong> {{ $payment->sale->invoice_number }}</p>
                        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($payment->amount, 0) }}</p>
                        <p><strong>Tanggal Pembayaran:</strong> {{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary">Kembali ke Marketplace</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
