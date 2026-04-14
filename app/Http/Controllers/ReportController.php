<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Total inventory metrics
        $totalItems = Inventory::count();
        // FIXED: Changed from getTotalValue() to total_value
        $totalValue = Inventory::all()->sum(fn($item) => $item->total_value);
        $lowStockCount = Inventory::lowStock()->count();
        $expiredCount = Inventory::expired()->count();
        $activeCount = Inventory::active()->count();

        // Top 10 items by stock value
        $topItems = Inventory::all()
            ->map(fn($item) => [
                'item_name' => $item->item_name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                // FIXED: Changed from getTotalValue() to total_value
                'total_value' => $item->total_value,
                'category' => $item->category,
            ])
            ->sortByDesc('total_value')
            ->take(10)
            ->values();

        // Low stock items
        $lowStockItems = Inventory::lowStock()
            ->orderBy('quantity', 'asc')
            ->take(8)
            ->get();

        // Category breakdown
        $categoryBreakdown = Inventory::all()
            ->groupBy('category')
            ->map(fn($items) => [
                'count' => $items->count(),
                // FIXED: Changed from getTotalValue() to total_value
                'total_value' => $items->sum(fn($item) => $item->total_value),
                'avg_price' => $items->avg('unit_price'),
            ])
            ->toArray();

        // Expiring soon (within 30 days)
        $expiringItems = Inventory::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->orderBy('expiry_date')
            ->take(8)
            ->get();

        // Status breakdown
        $statusBreakdown = Inventory::all()
            ->groupBy('status')
            ->map(fn($items) => [
                'count' => $items->count(),
                // FIXED: Changed from getTotalValue() to total_value
                'total_value' => $items->sum(fn($item) => $item->total_value),
            ])
            ->toArray();

        return view('reports.index', compact(
            'totalItems',
            'totalValue',
            'lowStockCount',
            'expiredCount',
            'activeCount',
            'topItems',
            'lowStockItems',
            'categoryBreakdown',
            'expiringItems',
            'statusBreakdown'
        ));
    }

    /**
     * Generate and export inventory report
     */
    public function generate(Request $request)
    {
        // Validate filter parameters
        $request->validate([
            'report_type' => 'required|in:all,low_stock,expired,by_category,by_status',
            'format' => 'required|in:csv,excel',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'category' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $query = Inventory::query();
        $filename = 'inventory_report_' . now()->format('Y-m-d_His');

        // Apply filters based on report type
        switch ($request->report_type) {
            case 'low_stock':
                $query = Inventory::lowStock();
                $filename .= '_low_stock';
                break;
            case 'expired':
                $query = Inventory::expired();
                $filename .= '_expired';
                break;
            case 'by_category':
                if ($request->category) {
                    $query->where('category', $request->category);
                }
                $filename .= '_' . ($request->category ?? 'all_categories');
                break;
            case 'by_status':
                if ($request->status) {
                    $query->where('status', $request->status);
                }
                $filename .= '_' . ($request->status ?? 'all_status');
                break;
        }

        // Apply date range if provided
        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $items = $query->orderBy('updated_at', 'desc')->get();

        if ($request->format === 'csv') {
            return $this->exportCSV($items, $filename);
        } else {
            return $this->exportExcel($items, $filename);
        }
    }

    /**
     * Export inventory data as CSV
     */
    private function exportCSV($items, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$filename.csv",
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header
            fputcsv($file, [
                'Item Code',
                'Item Name',
                'Category',
                'Quantity',
                'Unit',
                'Unit Price',
                'Total Value',
                'Reorder Level',
                'Supplier',
                'Batch Number',
                'Expiry Date',
                'Status',
                'Last Restocked',
                'Created At',
            ]);

            // CSV Data
            foreach ($items as $item) {
                fputcsv($file, [
                    $item->item_code,
                    $item->item_name,
                    $item->category,
                    $item->quantity,
                    $item->unit,
                    number_format($item->unit_price, 2),
                    // FIXED: Changed from getTotalValue() to total_value
                    number_format($item->total_value, 2),
                    $item->reorder_level,
                    $item->supplier,
                    $item->batch_number,
                    $item->expiry_date ? $item->expiry_date->format('Y-m-d') : 'N/A',
                    ucfirst($item->status),
                    $item->last_restocked_at ? $item->last_restocked_at->format('Y-m-d H:i') : 'N/A',
                    $item->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export inventory data as Excel (CSV format)
     */
    private function exportExcel($items, $filename)
    {
        // For now, Excel export uses same CSV format
        // To use true Excel format, integrate a package like maatwebsite/excel
        return $this->exportCSV($items, $filename);
    }

    /**
     * Show a preview of the report before download
     */
    public function preview(Request $request)
    {
        $filters = $request->validate([
            'report_type' => 'nullable|in:all,low_stock,expired,by_category,by_status',
            'category' => 'nullable|string',
            'status' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $query = Inventory::query();

        switch ($filters['report_type'] ?? 'all') {
            case 'low_stock':
                $query = $query->lowStock();
                break;
            case 'expired':
                $query = $query->expired();
                break;
            case 'by_category':
                if (!empty($filters['category'])) {
                    $query->where('category', $filters['category']);
                }
                break;
            case 'by_status':
                if (!empty($filters['status'])) {
                    $query->where('status', $filters['status']);
                }
                break;
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        $previewItems = $query->orderBy('updated_at', 'desc')->paginate(25)->withQueryString();

        $summary = [
            'total_count' => $previewItems->total(),
            // FIXED: Changed from getTotalValue() to total_value
            'total_value' => $query->get()->sum(fn($item) => $item->total_value),
        ];

        return view('reports.preview', compact('previewItems', 'filters', 'summary'));
    }
}