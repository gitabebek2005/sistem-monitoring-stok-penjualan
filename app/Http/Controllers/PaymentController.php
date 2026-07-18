<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Sale;
use Midtrans\Config;
use Midtrans\Transaction;
use Midtrans\Snap;
use Midtrans\Notification;
use Exception;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$clientKey = env('MIDTRANS_CLIENT_KEY');
        Config::$isProduction = env('MIDTRANS_ENVIRONMENT') === 'production';
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Create payment request
     */
    public function createPayment(Request $request)
    {
        // Get data from session if redirected from checkout
        $saleId = session('sale_id') ?? $request->input('sale_id');
        $paymentType = session('payment_type') ?? $request->input('payment_type');

        if (!$saleId || !$paymentType) {
            return redirect()->route('marketplace.index')->with('error', 'Data pembayaran tidak valid');
        }

        // Clear session data
        session()->forget(['sale_id', 'payment_type']);

        $sale = Sale::findOrFail($saleId);

        // Check if payment already exists
        if ($sale->payment) {
            return back()->with('error', 'Pembayaran sudah dibuat untuk pesanan ini.');
        }

        $orderId = 'ORDER-' . $sale->invoice_number . '-' . time();

        // Prepare transaction details
        $transactionDetails = [
            'order_id' => $orderId,
            'gross_amount' => (int) $sale->total,
        ];

        // Prepare customer details
        $customerDetails = [
            'first_name' => $sale->customer ? explode(' ', $sale->customer->name)[0] : 'Guest',
            'last_name' => $sale->customer ? implode(' ', array_slice(explode(' ', $sale->customer->name), 1)) : '',
            'email' => $sale->customer ? $sale->customer->email : 'guest@example.com',
            'phone' => $sale->phone ?? '',
        ];

        // Prepare item details
        $itemDetails = [];
        foreach ($sale->saleDetails as $detail) {
            $itemDetails[] = [
                'id' => $detail->product->sku,
                'price' => (int) $detail->unit_price,
                'quantity' => $detail->quantity,
                'name' => $detail->product->name,
            ];
        }

        try {
            // Create Snap token
            $snapToken = Snap::getSnapToken([
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'enabled_payments' => $this->getEnabledPayments($request->payment_type),
            ]);

            // Create payment record
            $payment = Payment::create([
                'sale_id' => $sale->id,
                'payment_type' => $request->payment_type,
                'amount' => $sale->total,
                'status' => 'pending',
                'order_id' => $orderId,
                'payment_url' => "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}",
                'expired_at' => now()->addHours(24),
            ]);

            return view('payment.process', compact('snapToken', 'sale', 'payment'));

        } catch (Exception $e) {
            return back()->with('error', 'Gagal membuat pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Get enabled payment methods based on type
     */
    private function getEnabledPayments($type)
    {
        $payments = [
            'credit_card' => ['credit_card'],
            'bank_transfer' => ['bca_va', 'bni_va', 'bri_va', 'mandiri_bill', 'permata_va', 'cimb_va'],
            'e_wallet' => ['gopay', 'ovo', 'dana', 'linkaja', 'shopeepay'],
            'qris' => ['qris'],
        ];

        return $payments[$type] ?? [];
    }

    /**
     * Handle payment notification from Midtrans
     */
    public function notification(Request $request)
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $transactionId = $notification->transaction_id;

            // Find payment by order_id
            $payment = Payment::where('order_id', $orderId)->first();

            if (!$payment) {
                return response()->json(['status' => 'error', 'message' => 'Payment not found'], 404);
            }

            // Update payment based on status
            switch ($transactionStatus) {
                case 'capture':
                    if ($fraudStatus == 'challenge') {
                        $payment->status = 'pending';
                    } else if ($fraudStatus == 'accept') {
                        $payment->status = 'paid';
                        $payment->paid_at = now();
                        $payment->transaction_id = $transactionId;
                        $payment->sale()->update(['status' => 'paid']);
                    }
                    break;

                case 'settlement':
                    $payment->status = 'paid';
                    $payment->paid_at = now();
                    $payment->transaction_id = $transactionId;
                    $payment->sale()->update(['status' => 'paid']);
                    
                    // Deduct reserved stock and create stock movements
                    foreach ($payment->sale->saleDetails as $detail) {
                        $stock = $detail->product->stock;
                        $stock->quantity -= $detail->quantity;
                        $stock->reserved -= $detail->quantity;
                        $stock->save();
                        
                        // Create stock movement
                        \App\Models\StockMovement::create([
                            'product_id' => $detail->product->id,
                            'type' => 'out',
                            'quantity' => $detail->quantity,
                            'reference' => $payment->sale->invoice_number,
                            'description' => 'Penjualan marketplace ' . $payment->sale->invoice_number,
                            'user_id' => 1
                        ]);
                        
                        // Create notification for low stock
                        if ($stock->available <= $detail->product->min_stock) {
                            \App\Models\Notification::createNotification(
                                1,
                                'Stok Rendah Setelah Penjualan',
                                "Produk {$detail->product->name} stok tersisa: {$stock->available}",
                                'warning',
                                'stock'
                            );
                        }
                    }
                    break;

                case 'pending':
                    $payment->status = 'pending';
                    break;

                case 'deny':
                    $payment->status = 'failed';
                    $payment->sale()->update(['status' => 'cancelled']);
                    
                    // Release reserved stock
                    foreach ($payment->sale->saleDetails as $detail) {
                        $stock = $detail->product->stock;
                        $stock->reserved -= $detail->quantity;
                        $stock->save();
                    }
                    break;

                case 'expire':
                    $payment->status = 'expired';
                    $payment->sale()->update(['status' => 'cancelled']);
                    
                    // Release reserved stock
                    foreach ($payment->sale->saleDetails as $detail) {
                        $stock = $detail->product->stock;
                        $stock->reserved -= $detail->quantity;
                        $stock->save();
                    }
                    break;

                case 'cancel':
                    $payment->status = 'cancelled';
                    $payment->sale()->update(['status' => 'cancelled']);
                    
                    // Release reserved stock
                    foreach ($payment->sale->saleDetails as $detail) {
                        $stock = $detail->product->stock;
                        $stock->reserved -= $detail->quantity;
                        $stock->save();
                    }
                    break;
            }

            $payment->raw_response = $notification->getResponse();
            $payment->save();

            return response()->json(['status' => 'success']);

        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Payment success page
     */
    public function success(Request $request)
    {
        $orderId = $request->query('order_id');
        
        if (!$orderId) {
            return redirect()->route('marketplace.index')->with('error', 'Invalid order');
        }

        $payment = Payment::where('order_id', $orderId)->firstOrFail();

        return view('payment.success', compact('payment'));
    }

    /**
     * Payment failure page
     */
    public function failure(Request $request)
    {
        $orderId = $request->query('order_id');
        
        if (!$orderId) {
            return redirect()->route('marketplace.index')->with('error', 'Invalid order');
        }

        $payment = Payment::where('order_id', $orderId)->firstOrFail();

        return view('payment.failure', compact('payment'));
    }

    /**
     * Payment pending page
     */
    public function pending(Request $request)
    {
        $orderId = $request->query('order_id');
        
        if (!$orderId) {
            return redirect()->route('marketplace.index')->with('error', 'Invalid order');
        }

        $payment = Payment::where('order_id', $orderId)->firstOrFail();

        return view('payment.pending', compact('payment'));
    }

    /**
     * Check payment status
     */
    public function checkStatus($id)
    {
        $payment = Payment::findOrFail($id);

        try {
            $status = Transaction::status($payment->order_id);

            return response()->json([
                'status' => 'success',
                'data' => $status
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel payment
     */
    public function cancel($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran tidak dapat dibatalkan');
        }

        try {
            Transaction::cancel($payment->order_id);

            $payment->status = 'cancelled';
            $payment->save();

            $payment->sale()->update(['status' => 'cancelled']);

            return back()->with('success', 'Pembayaran berhasil dibatalkan');

        } catch (Exception $e) {
            return back()->with('error', 'Gagal membatalkan pembayaran: ' . $e->getMessage());
        }
    }
}
