<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductReturn;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Stock;
use App\Models\StockMovement;
use DB;

class ReturnController extends Controller
{
    public function index()
    {
        $returns = ProductReturn::with(['sale.customer', 'product', 'processedBy'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $saleId = $request->query('sale_id');
        $saleDetailId = $request->query('sale_detail_id');
        
        $sale = Sale::with('customer')->findOrFail($saleId);
        $saleDetail = SaleDetail::with('product')->findOrFail($saleDetailId);
        
        // Check if this item has already been returned
        $alreadyReturned = ProductReturn::where('sale_detail_id', $saleDetailId)
            ->where('status', '!=', 'rejected')
            ->sum('quantity');
        
        $availableToReturn = $saleDetail->quantity - $alreadyReturned;
        
        if ($availableToReturn <= 0) {
            return redirect()->back()->with('error', 'Item ini sudah dikembalikan semua.');
        }
        
        return view('returns.create', compact('sale', 'saleDetail', 'availableToReturn'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'sale_detail_id' => 'required|exists:sale_details,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'refund_amount' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
            'refund_type' => 'required|in:cash,bank_transfer,store_credit,replacement',
            'notes' => 'nullable|string'
        ]);

        $saleDetail = SaleDetail::findOrFail($request->sale_detail_id);
        
        // Check if quantity is valid
        $alreadyReturned = ProductReturn::where('sale_detail_id', $request->sale_detail_id)
            ->where('status', '!=', 'rejected')
            ->sum('quantity');
        
        $availableToReturn = $saleDetail->quantity - $alreadyReturned;
        
        if ($request->quantity > $availableToReturn) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jumlah pengembalian melebihi jumlah yang bisa dikembalikan. Maksimal: ' . $availableToReturn);
        }

        DB::beginTransaction();
        try {
            $productReturn = ProductReturn::create([
                'sale_id' => $request->sale_id,
                'sale_detail_id' => $request->sale_detail_id,
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'refund_amount' => $request->refund_amount,
                'reason' => $request->reason,
                'status' => 'pending',
                'refund_type' => $request->refund_type,
                'notes' => $request->notes
            ]);

            DB::commit();
            return redirect()->route('returns.index')
                ->with('success', 'Pengembalian produk berhasil diajukan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(ProductReturn $productReturn)
    {
        $productReturn->load(['sale.customer', 'saleDetail', 'product', 'processedBy']);
        return view('returns.show', compact('productReturn'));
    }

    public function approve(ProductReturn $productReturn)
    {
        if ($productReturn->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pengembalian dengan status pending yang bisa disetujui.');
        }

        DB::beginTransaction();
        try {
            // Update stock
            $stock = Stock::where('product_id', $productReturn->product_id)->first();
            if ($stock) {
                $stock->quantity += $productReturn->quantity;
                $stock->last_updated = now();
                $stock->save();

                // Create stock movement
                StockMovement::create([
                    'product_id' => $productReturn->product_id,
                    'type' => 'in',
                    'quantity' => $productReturn->quantity,
                    'reference' => 'Return #' . $productReturn->id,
                    'description' => 'Stok masuk dari pengembalian produk',
                    'user_id' => auth()->id() ?? 1
                ]);
            }

            // Update return status
            $productReturn->status = 'approved';
            $productReturn->processed_by = auth()->id();
            $productReturn->processed_at = now();
            $productReturn->save();

            DB::commit();
            return redirect()->back()->with('success', 'Pengembalian produk berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, ProductReturn $productReturn)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);

        if ($productReturn->status !== 'pending') {
            return redirect()->back()->with('error', 'Hanya pengembalian dengan status pending yang bisa ditolak.');
        }

        $productReturn->status = 'rejected';
        $productReturn->notes = ($productReturn->notes ?? '') . "\n\nDitolak: " . $request->rejection_reason;
        $productReturn->processed_by = auth()->id();
        $productReturn->processed_at = now();
        $productReturn->save();

        return redirect()->back()->with('success', 'Pengembalian produk berhasil ditolak.');
    }

    public function complete(ProductReturn $productReturn)
    {
        if ($productReturn->status !== 'approved') {
            return redirect()->back()->with('error', 'Hanya pengembalian dengan status approved yang bisa diselesaikan.');
        }

        $productReturn->status = 'completed';
        $productReturn->processed_at = now();
        $productReturn->save();

        return redirect()->back()->with('success', 'Pengembalian produk berhasil diselesaikan.');
    }
}
