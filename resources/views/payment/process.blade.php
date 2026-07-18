@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Pembayaran</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5>Ringkasan Pesanan</h5>
                        <p><strong>Invoice:</strong> {{ $sale->invoice_number }}</p>
                        <p><strong>Total:</strong> Rp {{ number_format($sale->total, 0) }}</p>
                        <p><strong>Metode Pembayaran:</strong> {{ ucfirst($payment->payment_type) }}</p>
                    </div>

                    <div class="text-center">
                        <p>Silakan selesaikan pembayaran Anda:</p>
                        <button id="pay-button" class="btn btn-success btn-lg">Bayar Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function() {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = "{{ route('payment.success') }}?order_id={{ $payment->order_id }}";
            },
            onPending: function(result) {
                window.location.href = "{{ route('payment.pending') }}?order_id={{ $payment->order_id }}";
            },
            onError: function(result) {
                window.location.href = "{{ route('payment.failure') }}?order_id={{ $payment->order_id }}";
            }
        });
    };
</script>
@endsection
