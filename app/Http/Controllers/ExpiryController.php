<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ExpiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function expiringSoon(Request $request)
    {
        $days = $request->get('days', 90);
        
        $expiringDrugs = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<=', Carbon::now()->addDays($days))
            ->where('expiry_date', '>', Carbon::now())
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        // Debug: Log the count
        \Log::info('Expiring soon count: ' . $expiringDrugs->count());
        
        $stats = [
            'total_expiring' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<=', Carbon::now()->addDays($days))
                ->where('expiry_date', '>', Carbon::now())
                ->count(),
            'critical_expiring' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<=', Carbon::now()->addDays(30))
                ->where('expiry_date', '>', Carbon::now())
                ->count(),
            'expired_count' => Inventory::whereNotNull('expiry_date')
                ->where('expiry_date', '<', Carbon::now())
                ->count(),
        ];
        
        $expiringThisMonth = Inventory::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->count();
        
        $expiringNextMonth = Inventory::whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [
                Carbon::now()->addMonth()->startOfMonth(),
                Carbon::now()->addMonth()->endOfMonth()
            ])->count();
        
        return view('inventory.expiring', compact(
            'expiringDrugs', 'stats', 'expiringThisMonth', 'expiringNextMonth', 'days'
        ));
    }
    
    public function expired()
    {
        // Get expired drugs
        $expiredDrugs = Inventory::whereNotNull('expiry_date')
            ->where('expiry_date', '<', Carbon::now())
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        // Debug: Log the count and data
        \Log::info('Expired drugs count: ' . $expiredDrugs->count());
        
        foreach($expiredDrugs as $drug) {
            \Log::info('Expired drug: ' . $drug->item_name . ' - ' . $drug->expiry_date);
        }
        
        $totalExpiredValue = $expiredDrugs->sum(function($drug) {
            return $drug->quantity * $drug->unit_price;
        });
        
        return view('inventory.expired', compact('expiredDrugs', 'totalExpiredValue'));
    }
    
    public function allExpiry()
    {
        $drugs = Inventory::whereNotNull('expiry_date')
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);
        
        // Debug: Log the count
        \Log::info('All expiry drugs count: ' . $drugs->count());
        
        return view('inventory.all_expiry', compact('drugs'));
    }
}