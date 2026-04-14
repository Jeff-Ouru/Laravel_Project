<?php

namespace App\Http\Controllers;

use App\Mail\LowStockNotification;
use App\Models\Inventory;
use App\Models\Sale;
use App\Models\User;
use App\Notifications\LowStockAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
// Dompdf
use PDF;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:inventory.view')->only(['index', 'show']);
        $this->middleware('permission:inventory.manage')->except(['index', 'show']);
    }

    /**
     * Display a listing of the inventory items.
     */
    public function index()
    {
        $inventory = Inventory::with('latestSale')->paginate(15);
        $lowStockCount = Inventory::where('quantity', '<', 10)->count();
        $expiredCount = Inventory::where('expiry_date', '<', now())->count();
        $totalValue = Inventory::active()->sum(DB::raw('quantity * unit_price'));
        
        // Get low stock and expired items
        $lowStockItems = Inventory::lowStock()->active()->get();
        $expiredItems = Inventory::where('expiry_date', '<', now())->get();

        // Send combined notification if there are low stock or expired items
        if ($lowStockCount > 0 || $expiredCount > 0) {
            $usersWithInventoryAccess = User::permission(['inventory.view', 'inventory.manage'])->distinct()->get();
            foreach ($usersWithInventoryAccess as $user) {
                Mail::to($user->email)->send(new LowStockNotification($lowStockItems, $expiredItems));
            }
        }

        return view('inventory.index', compact('inventory', 'lowStockCount', 'expiredCount', 'totalValue', 'expiredItems'));
    }

    /**
     * Show the form for creating a new inventory item.
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Store a newly created inventory item in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'item_code' => 'required|string',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'reorder_level' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'category' => 'required|string|max:50',
            'classification' => 'required|string|max:100',
            'status' => 'required|in:active,inactive,discontinued',
            'batches' => 'required|array|min:1',
            'batches.*.batch_number' => 'required|string|max:100',
            'batches.*.quantity' => 'required|integer|min:0',
            'batches.*.unit_price' => 'required|numeric|min:0',
            'batches.*.expiry_date' => 'nullable|date',
        ]);

        foreach ($validated['batches'] as $batch) {
            Inventory::create([
                'item_name' => $validated['item_name'],
                'item_code' => $validated['item_code'],
                'description' => $validated['description'] ?? null,
                'quantity' => $batch['quantity'],
                'unit' => $validated['unit'],
                'unit_price' => $batch['unit_price'],
                'reorder_level' => $validated['reorder_level'],
                'expiry_date' => $batch['expiry_date'] ?? null,
                'batch_number' => $batch['batch_number'],
                'supplier' => $validated['supplier'] ?? null,
                'category' => $validated['category'],
                'status' => $validated['status'],
                'last_restocked_at' => now(),
            ]);
        }

        return redirect()->route('inventory.index')
                        ->with('success', 'Inventory batch(es) created successfully.');
    }

    /**
     * Display the specified inventory item.
     */
    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    /**
     * Show the form for editing the specified inventory item.
     */
    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    /**
     * Update the specified inventory item in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'item_code' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'batch_number' => 'nullable|string|max:100',
            'supplier' => 'nullable|string|max:255',
            'category' => 'required|string|max:50',
            'classification' => 'required|string|max:100',
            'status' => 'required|in:active,inactive,discontinued',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')
                        ->with('success', 'Inventory item updated successfully.');
    }

    /**
     * Remove the specified inventory item from storage.
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')
                        ->with('success', 'Inventory item deleted successfully.');
    }

    /**
     * Send low stock notifications via email
     */
    public function sendLowStockNotifications()
    {
        $lowStockItems = Inventory::lowStock()->active()->get();

        if ($lowStockItems->isEmpty()) {
            return redirect()->route('inventory.index')
                            ->with('info', 'No low stock items found to notify about.');
        }

        $usersWithInventoryAccess = User::permission(['inventory.view', 'inventory.manage'])->distinct()->get();

        if ($usersWithInventoryAccess->isEmpty()) {
            return redirect()->route('inventory.index')
                            ->with('warning', 'No users with inventory access found to send notifications to.');
        }

        foreach ($usersWithInventoryAccess as $user) {
            Mail::to($user->email)->send(new LowStockNotification($lowStockItems));
        }

        return redirect()->route('inventory.index')
                        ->with('success', 'Low stock email sent to ' . $usersWithInventoryAccess->count() . ' user(s) successfully!');
    }

/**
 * Sell inventory item(s)
 */
public function sell(Request $request)
{
    $request->validate([
        'item_id' => 'required|exists:inventory,id',
        'quantity_sold' => 'required|integer|min:1',
    ]);

    $item = Inventory::find($request->item_id);

        if ($item->status !== 'active') {
            return redirect()->back()->with('error', 'Cannot sell inactive or discontinued items.');
        }

        if ($item->expiry_date && $item->expiry_date->isPast()) {
            return redirect()->back()->with('error', 'Cannot sell expired items.');
        }

        if ($item->quantity < $request->quantity_sold) {
            return redirect()->back()->with('error', 'Insufficient stock. Available: ' . $item->quantity . ' ' . $item->unit);
        }

        $previousQuantity = $item->quantity;
        $quantity_sold = $request->quantity_sold;
        $totalPrice = $item->unit_price * $quantity_sold;

        $item->quantity -= $quantity_sold;
        $item->save();

        if ($item->quantity < 10 && $previousQuantity >= 10) {
            $usersWithInventoryAccess = User::permission(['inventory.view', 'inventory.manage'])->distinct()->get();
            foreach ($usersWithInventoryAccess as $user) {
                Mail::to($user->email)->send(new LowStockNotification([$item]));
            }
        }

        $sale = Sale::create([
            'inventory_id' => $item->id,
            'user_id' => auth()->id(),
            'sale_number' => 'S-' . now()->format('YmdHis') . '-' . $item->id,
            'quantity_sold' => $quantity_sold,
            'unit_price' => $item->unit_price,
            'total_price' => $totalPrice,
            'item_name' => $item->item_name,
            'item_code' => $item->item_code,
            'unit' => $item->unit,
            'sold_at' => now(),
        ]);

        Log::info('Sale created', [
            'sale_id' => $sale->id,
            'item_id' => $item->id,
            'quantity_sold' => $quantity_sold,
            'total_price' => $totalPrice,
            'user_id' => auth()->id(),
        ]);

        $pdf = PDF::loadView('receipts.sale', compact('sale'));

        return $pdf->download('receipt_' . $sale->sale_number . '.pdf');
    }

    public function generateReceipt(Sale $sale)
    {
        $pdf = PDF::loadView('receipts.sale', compact('sale'));

        return $pdf->download('receipt_' . $sale->sale_number . '.pdf');
    }
}
