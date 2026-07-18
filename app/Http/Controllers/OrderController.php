<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Sale::with(['customer', 'saleDetails.product'])
            ->whereNotNull('order_status')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('orders.index', compact('orders'));
    }

    public function show(Sale $order)
    {
        $order->load(['customer', 'saleDetails.product', 'user']);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Sale $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,packing,shipped,delivered,cancelled'
        ]);

        try {
            $order->order_status = $request->order_status;
            $order->order_status_updated_at = now();
            $order->save();

            return redirect()->back()
                ->with('success', 'Status pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Sale $order)
    {
        $order->load(['customer', 'saleDetails.product']);
        $customers = \App\Models\Customer::where('is_active', true)->orderBy('name')->get();
        $products = \App\Models\Product::with(['stock', 'category'])->active()->get();
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Sale $order)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer,credit',
            'shipping_address' => 'nullable|string',
            'phone' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Restore stock for old items
            foreach ($order->saleDetails as $detail) {
                $stock = \App\Models\Stock::where('product_id', $detail->product_id)->first();
                if ($stock) {
                    $stock->quantity += $detail->quantity;
                    $stock->last_updated = now();
                    $stock->save();
                }
            }

            // Delete old sale details
            $order->saleDetails()->delete();

            // Calculate new totals
            $subtotal = 0;
            $saleItems = [];

            foreach ($request->items as $item) {
                $product = \App\Models\Product::with('stock')->findOrFail($item['product_id']);

                if (!$product->stock || $product->stock->available < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi");
                }

                $unitPrice = $product->selling_price;
                $quantity = $item['quantity'];
                $itemSubtotal = $unitPrice * $quantity;
                $subtotal += $itemSubtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $itemSubtotal,
                    'discount' => 0
                ];
            }

            // Update sale
            $order->customer_id = $request->customer_id;
            $order->subtotal = $subtotal;
            $order->total = $subtotal;
            $order->paid_amount = $subtotal;
            $order->payment_method = $request->payment_method;
            $order->shipping_address = $request->shipping_address;
            $order->phone = $request->phone;
            $order->save();

            // Create new sale details and update stock
            foreach ($saleItems as $item) {
                \App\Models\SaleDetail::create(array_merge($item, ['sale_id' => $order->id]));

                $product = \App\Models\Product::with('stock')->find($item['product_id']);
                $stock = $product->stock;
                $stock->quantity -= $item['quantity'];
                $stock->last_updated = now();
                $stock->save();

                \App\Models\StockMovement::create([
                    'product_id' => $item['product_id'],
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reference' => $order->invoice_number,
                    'description' => 'Update Penjualan ' . $order->invoice_number,
                    'user_id' => auth()->id() ?? 1
                ]);
            }

            DB::commit();
            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Sale $order)
    {
        DB::beginTransaction();
        try {
            // Restore stock
            foreach ($order->saleDetails as $detail) {
                $stock = \App\Models\Stock::where('product_id', $detail->product_id)->first();
                if ($stock) {
                    $stock->quantity += $detail->quantity;
                    $stock->last_updated = now();
                    $stock->save();
                }

                // Create stock movement record for restoration
                \App\Models\StockMovement::create([
                    'product_id' => $detail->product_id,
                    'type' => 'in',
                    'quantity' => $detail->quantity,
                    'reference' => $order->invoice_number,
                    'description' => 'Pengembalian Stok dari Pesanan ' . $order->invoice_number,
                    'user_id' => auth()->id() ?? 1
                ]);
            }

            // Delete sale details
            $order->saleDetails()->delete();

            // Delete sale
            $order->delete();

            DB::commit();
            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dihapus dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
