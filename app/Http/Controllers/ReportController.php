<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use App\Models\Customer;
use Carbon\Carbon;
use PDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportController extends Controller
{
    public function index()
    {
        $reportCategories = [
            [
                'name' => 'Laporan Penjualan',
                'description' => 'Analisis penjualan dan pendapatan',
                'icon' => 'fa-chart-line',
                'color' => 'success',
                'reports' => [
                    ['name' => 'Laporan Harian', 'route' => 'reports.sales.daily', 'icon' => 'fa-calendar-day'],
                    ['name' => 'Laporan Bulanan', 'route' => 'reports.sales.monthly', 'icon' => 'fa-calendar-alt'],
                    ['name' => 'Laporan Per Produk', 'route' => 'reports.sales.product', 'icon' => 'fa-box'],
                    ['name' => 'Laporan Per Pelanggan', 'route' => 'reports.sales.customer', 'icon' => 'fa-users'],
                ]
            ],
            [
                'name' => 'Laporan Stok',
                'description' => 'Monitoring dan pergerakan stok',
                'icon' => 'fa-boxes',
                'color' => 'warning',
                'reports' => [
                    ['name' => 'Stok Saat Ini', 'route' => 'reports.stock.current', 'icon' => 'fa-cubes'],
                    ['name' => 'Stok Rendah', 'route' => 'reports.stock.low', 'icon' => 'fa-exclamation-triangle'],
                    ['name' => 'Pergerakan Stok', 'route' => 'reports.stock.movement', 'icon' => 'fa-exchange-alt'],
                ]
            ],
            [
                'name' => 'Laporan Produk',
                'description' => 'Data dan performa produk',
                'icon' => 'fa-box-open',
                'color' => 'info',
                'reports' => [
                    ['name' => 'Semua Produk', 'route' => 'reports.products.all', 'icon' => 'fa-list'],
                    ['name' => 'Produk Terlaris', 'route' => 'reports.products.bestseller', 'icon' => 'fa-star'],
                    ['name' => 'Produk Per Kategori', 'route' => 'reports.products.category', 'icon' => 'fa-tags'],
                ]
            ],
            [
                'name' => 'Laporan Pelanggan',
                'description' => 'Data dan aktivitas pelanggan',
                'icon' => 'fa-user-friends',
                'color' => 'primary',
                'reports' => [
                    ['name' => 'Semua Pelanggan', 'route' => 'reports.customers.all', 'icon' => 'fa-users'],
                    ['name' => 'Pelanggan Aktif', 'route' => 'reports.customers.active', 'icon' => 'fa-user-check'],
                ]
            ],
        ];

        return view('reports.index', compact('reportCategories'));
    }

    // Sales Reports
    public function salesDaily(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();
        $sales = Sale::with(['customer', 'saleDetails.product'])
            ->whereDate('sale_date', $date)
            ->orderBy('sale_date', 'desc')
            ->get();

        $total = $sales->sum('total');
        $count = $sales->count();

        return view('reports.sales.daily', compact('sales', 'date', 'total', 'count'));
    }

    public function salesMonthly(Request $request)
    {
        $month = $request->month ?? Carbon::now()->format('Y-m');
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();

        $sales = Sale::with(['customer', 'saleDetails.product'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date', 'desc')
            ->get();

        $total = $sales->sum('total');
        $count = $sales->count();
        $monthName = Carbon::parse($month . '-01')->format('F Y');

        return view('reports.sales.monthly', compact('sales', 'month', 'monthName', 'total', 'count'));
    }

    public function salesProduct()
    {
        $products = Product::with(['category', 'saleDetails' => function($q) {
            $q->whereHas('sale', function($sale) {
                $sale->where('status', 'paid');
            });
        }])
        ->active()
        ->get()
        ->map(function($product) {
            $totalSold = $product->saleDetails->sum('quantity');
            $totalRevenue = $product->saleDetails->sum('subtotal');
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category->name ?? '-',
                'total_sold' => $totalSold,
                'total_revenue' => $totalRevenue,
            ];
        })
        ->sortByDesc('total_sold')
        ->values();

        return view('reports.sales.product', compact('products'));
    }

    public function salesCustomer()
    {
        $customers = Customer::with(['sales' => function($q) {
            $q->where('status', 'paid');
        }])
        ->orderBy('name')
        ->get()
        ->map(function($customer) {
            $totalSpent = $customer->sales->sum('total');
            $totalOrders = $customer->sales->count();
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'code' => $customer->code,
                'total_spent' => $totalSpent,
                'total_orders' => $totalOrders,
            ];
        })
        ->sortByDesc('total_spent')
        ->values();

        return view('reports.sales.customer', compact('customers'));
    }

    // Stock Reports
    public function stockCurrent()
    {
        $stocks = Stock::with('product.category')
            ->has('product')
            ->get()
            ->map(function($stock) {
                return [
                    'id' => $stock->id,
                    'product_name' => $stock->product->name,
                    'sku' => $stock->product->sku,
                    'category' => $stock->product->category->name ?? '-',
                    'available' => $stock->available,
                    'quantity' => $stock->quantity,
                    'unit' => $stock->product->unit,
                    'min_stock' => $stock->product->min_stock,
                    'status' => $stock->available <= 0 ? 'Habis' : 
                              ($stock->available <= $stock->product->min_stock ? 'Stok Rendah' : 'Tersedia'),
                ];
            })
            ->sortBy('status')
            ->values();

        return view('reports.stock.current', compact('stocks'));
    }

    public function stockLow()
    {
        $stocks = Stock::with('product.category')
            ->has('product')
            ->get()
            ->filter(function($stock) {
                return $stock->available <= $stock->product->min_stock;
            })
            ->map(function($stock) {
                return [
                    'id' => $stock->id,
                    'product_name' => $stock->product->name,
                    'sku' => $stock->product->sku,
                    'category' => $stock->product->category->name ?? '-',
                    'available' => $stock->available,
                    'min_stock' => $stock->product->min_stock,
                    'unit' => $stock->product->unit,
                    'deficit' => $stock->product->min_stock - $stock->available,
                ];
            })
            ->sortBy('available')
            ->values();

        return view('reports.stock.low', compact('stocks'));
    }

    public function stockMovement()
    {
        $movements = \App\Models\StockMovement::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(100)
            ->get();

        return view('reports.stock.movement', compact('movements'));
    }

    // Product Reports
    public function productsAll()
    {
        $products = Product::with('category')
            ->active()
            ->orderBy('name')
            ->get();

        return view('reports.products.all', compact('products'));
    }

    public function productsBestseller()
    {
        $products = Product::with(['category', 'saleDetails' => function($q) {
            $q->whereHas('sale', function($sale) {
                $sale->where('status', 'paid');
            });
        }])
        ->active()
        ->get()
        ->map(function($product) {
            $totalSold = $product->saleDetails->sum('quantity');
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category->name ?? '-',
                'total_sold' => $totalSold,
                'selling_price' => $product->selling_price,
            ];
        })
        ->filter(function($product) {
            return $product['total_sold'] > 0;
        })
        ->sortByDesc('total_sold')
        ->take(20)
        ->values();

        return view('reports.products.bestseller', compact('products'));
    }

    public function productsCategory()
    {
        $categories = Category::withCount(['products' => function($q) {
            $q->where('is_active', true);
        }])
        ->active()
        ->orderBy('name')
        ->get();

        return view('reports.products.category', compact('categories'));
    }

    // Customer Reports
    public function customersAll()
    {
        $customers = Customer::orderBy('name')->get();
        return view('reports.customers.all', compact('customers'));
    }

    public function customersActive()
    {
        $customers = Customer::where('is_active', true)
            ->orderBy('name')
            ->get();
        return view('reports.customers.active', compact('customers'));
    }

    // Export Functions
    public function exportPDF($reportType)
    {
        switch($reportType) {
            case 'sales-daily':
                $date = request()->date ?? Carbon::today()->toDateString();
                $sales = Sale::with(['customer', 'saleDetails.product'])
                    ->whereDate('sale_date', $date)
                    ->orderBy('sale_date', 'desc')
                    ->get();
                $total = $sales->sum('total');
                $count = $sales->count();
                $data = compact('sales', 'date', 'total', 'count');
                $view = 'reports.pdf.sales-daily';
                $filename = 'laporan-penjualan-harian-' . $date . '.pdf';
                break;
                
            case 'sales-monthly':
                $month = request()->month ?? Carbon::now()->format('Y-m');
                $startDate = Carbon::parse($month . '-01')->startOfMonth();
                $endDate = Carbon::parse($month . '-01')->endOfMonth();
                $sales = Sale::with(['customer', 'saleDetails.product'])
                    ->whereBetween('sale_date', [$startDate, $endDate])
                    ->orderBy('sale_date', 'desc')
                    ->get();
                $total = $sales->sum('total');
                $count = $sales->count();
                $monthName = Carbon::parse($month . '-01')->format('F Y');
                $data = compact('sales', 'month', 'monthName', 'total', 'count');
                $view = 'reports.pdf.sales-monthly';
                $filename = 'laporan-penjualan-bulanan-' . $month . '.pdf';
                break;
                
            case 'stock-current':
                $stocks = Stock::with('product.category')
                    ->has('product')
                    ->get()
                    ->map(function($stock) {
                        return [
                            'id' => $stock->id,
                            'product_name' => $stock->product->name,
                            'sku' => $stock->product->sku,
                            'category' => $stock->product->category->name ?? '-',
                            'available' => $stock->available,
                            'quantity' => $stock->quantity,
                            'unit' => $stock->product->unit,
                            'min_stock' => $stock->product->min_stock,
                            'status' => $stock->available <= 0 ? 'Habis' :
                                      ($stock->available <= $stock->product->min_stock ? 'Stok Rendah' : 'Tersedia'),
                        ];
                    })
                    ->sortBy('status')
                    ->values();
                $data = compact('stocks');
                $view = 'reports.pdf.stock-current';
                $filename = 'laporan-stok-saat-ini.pdf';
                break;

            case 'products-all':
                $products = Product::with('category')
                    ->active()
                    ->orderBy('name')
                    ->get();
                $data = compact('products');
                $view = 'reports.pdf.products-all';
                $filename = 'laporan-semua-produk.pdf';
                break;

            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }
        
        $pdf = PDF::loadView($view, $data);
        return $pdf->download($filename);
    }

    public function exportExcel($reportType)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        switch($reportType) {
            case 'sales-daily':
                $date = request()->date ?? Carbon::today()->toDateString();
                $sales = Sale::with(['customer', 'saleDetails.product'])
                    ->whereDate('sale_date', $date)
                    ->orderBy('sale_date', 'desc')
                    ->get();
                $total = $sales->sum('total');
                $count = $sales->count();

                // Header
                $sheet->setCellValue('A1', 'LAPORAN PENJUALAN HARIAN');
                $sheet->mergeCells('A1:F1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Tanggal: ' . date('d F Y', strtotime($date)));
                $sheet->mergeCells('A2:F2');
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A3', 'Total Transaksi: ' . $count);
                $sheet->mergeCells('A3:F3');
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A4', 'Total Pendapatan: Rp ' . number_format($total, 0, ',', '.'));
                $sheet->mergeCells('A4:F4');
                $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table headers
                $sheet->setCellValue('A6', 'No');
                $sheet->setCellValue('B6', 'ID Transaksi');
                $sheet->setCellValue('C6', 'Tanggal');
                $sheet->setCellValue('D6', 'Pelanggan');
                $sheet->setCellValue('E6', 'Total');
                $sheet->setCellValue('F6', 'Status');

                // Style header
                $sheet->getStyle('A6:F6')->getFont()->setBold(true);
                $sheet->getStyle('A6:F6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E0E0E0');
                $sheet->getStyle('A6:F6')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Data
                $row = 7;
                foreach($sales as $index => $sale) {
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValue('B' . $row, $sale->invoice_number ?? $sale->id);
                    $sheet->setCellValue('C' . $row, date('d/m/Y H:i', strtotime($sale->sale_date)));
                    $sheet->setCellValue('D' . $row, $sale->customer->name ?? 'Umum');
                    $sheet->setCellValue('E' . $row, $sale->total);
                    $sheet->setCellValue('F' . $row, ucfirst($sale->status ?? '-'));

                    $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $row++;
                }

                // Total
                $sheet->setCellValue('E' . $row, 'Grand Total:');
                $sheet->setCellValue('F' . $row, $total);
                $sheet->getStyle('E' . $row . ':F' . $row)->getFont()->setBold(true);

                $filename = 'laporan-penjualan-harian-' . $date . '.xlsx';
                break;

            case 'sales-monthly':
                $month = request()->month ?? Carbon::now()->format('Y-m');
                $startDate = Carbon::parse($month . '-01')->startOfMonth();
                $endDate = Carbon::parse($month . '-01')->endOfMonth();
                $sales = Sale::with(['customer', 'saleDetails.product'])
                    ->whereBetween('sale_date', [$startDate, $endDate])
                    ->orderBy('sale_date', 'desc')
                    ->get();
                $total = $sales->sum('total');
                $count = $sales->count();
                $monthName = Carbon::parse($month . '-01')->format('F Y');

                // Header
                $sheet->setCellValue('A1', 'LAPORAN PENJUALAN BULANAN');
                $sheet->mergeCells('A1:F1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Periode: ' . $monthName);
                $sheet->mergeCells('A2:F2');
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A3', 'Total Transaksi: ' . $count);
                $sheet->mergeCells('A3:F3');
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A4', 'Total Pendapatan: Rp ' . number_format($total, 0, ',', '.'));
                $sheet->mergeCells('A4:F4');
                $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table headers
                $sheet->setCellValue('A6', 'No');
                $sheet->setCellValue('B6', 'ID Transaksi');
                $sheet->setCellValue('C6', 'Tanggal');
                $sheet->setCellValue('D6', 'Pelanggan');
                $sheet->setCellValue('E6', 'Total');
                $sheet->setCellValue('F6', 'Status');

                // Style header
                $sheet->getStyle('A6:F6')->getFont()->setBold(true);
                $sheet->getStyle('A6:F6')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E0E0E0');
                $sheet->getStyle('A6:F6')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Data
                $row = 7;
                foreach($sales as $index => $sale) {
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValue('B' . $row, $sale->invoice_number ?? $sale->id);
                    $sheet->setCellValue('C' . $row, date('d/m/Y H:i', strtotime($sale->sale_date)));
                    $sheet->setCellValue('D' . $row, $sale->customer->name ?? 'Umum');
                    $sheet->setCellValue('E' . $row, $sale->total);
                    $sheet->setCellValue('F' . $row, ucfirst($sale->status ?? '-'));

                    $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $row++;
                }

                // Total
                $sheet->setCellValue('E' . $row, 'Grand Total:');
                $sheet->setCellValue('F' . $row, $total);
                $sheet->getStyle('E' . $row . ':F' . $row)->getFont()->setBold(true);

                $filename = 'laporan-penjualan-bulanan-' . $month . '.xlsx';
                break;

            case 'stock-current':
                $stocks = Stock::with('product.category')
                    ->has('product')
                    ->get()
                    ->map(function($stock) {
                        return [
                            'id' => $stock->id,
                            'product_name' => $stock->product->name,
                            'sku' => $stock->product->sku,
                            'category' => $stock->product->category->name ?? '-',
                            'available' => $stock->available,
                            'quantity' => $stock->quantity,
                            'unit' => $stock->product->unit,
                            'min_stock' => $stock->product->min_stock,
                            'status' => $stock->available <= 0 ? 'Habis' :
                                      ($stock->available <= $stock->product->min_stock ? 'Stok Rendah' : 'Tersedia'),
                        ];
                    })
                    ->sortBy('status')
                    ->values();

                // Header
                $sheet->setCellValue('A1', 'LAPORAN STOK SAAT INI');
                $sheet->mergeCells('A1:I1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Tanggal Laporan: ' . date('d F Y'));
                $sheet->mergeCells('A2:I2');
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A3', 'Total Produk: ' . $stocks->count());
                $sheet->mergeCells('A3:I3');
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table headers
                $sheet->setCellValue('A5', 'No');
                $sheet->setCellValue('B5', 'SKU');
                $sheet->setCellValue('C5', 'Nama Produk');
                $sheet->setCellValue('D5', 'Kategori');
                $sheet->setCellValue('E5', 'Stok Tersedia');
                $sheet->setCellValue('F5', 'Stok Total');
                $sheet->setCellValue('G5', 'Satuan');
                $sheet->setCellValue('H5', 'Min. Stok');
                $sheet->setCellValue('I5', 'Status');

                // Style header
                $sheet->getStyle('A5:I5')->getFont()->setBold(true);
                $sheet->getStyle('A5:I5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E0E0E0');
                $sheet->getStyle('A5:I5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Data
                $row = 6;
                foreach($stocks as $index => $stock) {
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValue('B' . $row, $stock['sku']);
                    $sheet->setCellValue('C' . $row, $stock['product_name']);
                    $sheet->setCellValue('D' . $row, $stock['category']);
                    $sheet->setCellValue('E' . $row, $stock['available']);
                    $sheet->setCellValue('F' . $row, $stock['quantity']);
                    $sheet->setCellValue('G' . $row, $stock['unit']);
                    $sheet->setCellValue('H' . $row, $stock['min_stock']);
                    $sheet->setCellValue('I' . $row, $stock['status']);

                    $sheet->getStyle('A' . $row . ':I' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $row++;
                }

                $filename = 'laporan-stok-saat-ini.xlsx';
                break;

            case 'products-all':
                $products = Product::with('category')
                    ->active()
                    ->orderBy('name')
                    ->get();

                // Header
                $sheet->setCellValue('A1', 'LAPORAN SEMUA PRODUK');
                $sheet->mergeCells('A1:J1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Tanggal Laporan: ' . date('d F Y'));
                $sheet->mergeCells('A2:J2');
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A3', 'Total Produk: ' . $products->count());
                $sheet->mergeCells('A3:J3');
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table headers
                $sheet->setCellValue('A5', 'No');
                $sheet->setCellValue('B5', 'SKU');
                $sheet->setCellValue('C5', 'Nama Produk');
                $sheet->setCellValue('D5', 'Kategori');
                $sheet->setCellValue('E5', 'Harga Beli');
                $sheet->setCellValue('F5', 'Harga Jual');
                $sheet->setCellValue('G5', 'Stok');
                $sheet->setCellValue('H5', 'Satuan');
                $sheet->setCellValue('I5', 'Min. Stok');
                $sheet->setCellValue('J5', 'Status');

                // Style header
                $sheet->getStyle('A5:J5')->getFont()->setBold(true);
                $sheet->getStyle('A5:J5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E0E0E0');
                $sheet->getStyle('A5:J5')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Data
                $row = 6;
                foreach($products as $index => $product) {
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValue('B' . $row, $product->sku);
                    $sheet->setCellValue('C' . $row, $product->name);
                    $sheet->setCellValue('D' . $row, $product->category->name ?? '-');
                    $sheet->setCellValue('E' . $row, $product->purchase_price);
                    $sheet->setCellValue('F' . $row, $product->selling_price);
                    $sheet->setCellValue('G' . $row, $product->current_stock);
                    $sheet->setCellValue('H' . $row, $product->unit);
                    $sheet->setCellValue('I' . $row, $product->min_stock);
                    $sheet->setCellValue('J' . $row, $product->is_active ? 'Aktif' : 'Non-aktif');

                    $sheet->getStyle('A' . $row . ':J' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    $row++;
                }

                $filename = 'laporan-semua-produk.xlsx';
                break;

            default:
                return redirect()->back()->with('error', 'Tipe laporan tidak valid');
        }

        // Auto-size columns
        foreach(range('A', $sheet->getHighestDataColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // Receipt Printing
    public function printReceipt($id)
    {
        $sale = Sale::with(['customer', 'saleDetails.product', 'user'])
            ->findOrFail($id);

        return view('reports.receipt', compact('sale'));
    }

    // Receipt PDF Download
    public function downloadReceiptPDF($id)
    {
        $sale = Sale::with(['customer', 'saleDetails.product', 'user'])
            ->findOrFail($id);

        $pdf = PDF::loadView('reports.receipt-pdf', compact('sale'));
        
        return $pdf->download('struk-' . $sale->invoice_number . '.pdf');
    }

    private function getReportData($reportType)
    {
        // Implement data retrieval for different report types
        // This is a placeholder - implement based on actual needs
        return [
            'headers' => [],
            'rows' => []
        ];
    }
}
