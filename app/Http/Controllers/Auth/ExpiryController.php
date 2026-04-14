<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ExpiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function expired()
    {
        $now = Carbon::now();
        
        // Get expired drugs
        $expiredDrugs = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<', $now)
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        // Calculate total value of expired drugs
        $totalExpiredValue = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<', $now)
            ->sum(\DB::raw('quantity * unit_price'));
        
        return view('inventory.expired', compact('expiredDrugs', 'totalExpiredValue'));
    }
    
    public function expiringSoon(Request $request)
    {
        $days = $request->get('days', 90);
        $now = Carbon::now();
        
        $expiringDrugs = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $now->copy()->addDays($days))
            ->where('expiry_date', '>', $now)
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        $stats = [
            'total_expiring' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<=', $now->copy()->addDays($days))
                ->where('expiry_date', '>', $now)
                ->count(),
            'critical_expiring' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<=', $now->copy()->addDays(30))
                ->where('expiry_date', '>', $now)
                ->count(),
            'expired_count' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<', $now)
                ->count(),
        ];
        
        $expiringThisMonth = Inventory::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth()
            ])->count();
        
        $expiringNextMonth = Inventory::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                $now->copy()->addMonth()->startOfMonth(),
                $now->copy()->addMonth()->endOfMonth()
            ])->count();
        
        return view('inventory.expiring', compact(
            'expiringDrugs', 'stats', 'expiringThisMonth', 'expiringNextMonth', 'days'
        ));
    }
    
    public function allExpiry()
    {
        $drugs = Inventory::whereNotNull('expiry_date')
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        return view('inventory.all_expiry', compact('drugs'));
    }

    // Add this missing method for API alerts
    public function getExpiryAlerts()
    {
        $now = Carbon::now();
        
        $criticalExpiring = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $now->copy()->addDays(30))
            ->where('expiry_date', '>', $now)
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'expiry_date' => $item->expiry_date->format('Y-m-d'),
                    'days_left' => $now->diffInDays($item->expiry_date),
                    'quantity' => $item->quantity
                ];
            });
            
        $expired = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<', $now)
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'expiry_date' => $item->expiry_date->format('Y-m-d'),
                    'days_overdue' => $item->expiry_date->diffInDays($now),
                    'quantity' => $item->quantity
                ];
            });
        
        return response()->json([
            'success' => true,
            'critical_count' => $criticalExpiring->count(),
            'expired_count' => $expired->count(),
            'critical_items' => $criticalExpiring,
            'expired_items' => $expired,
            'last_updated' => $now->format('Y-m-d H:i:s')
        ]);
    }
}