<?php

namespace App\Models;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'item_name',
        'item_code',
        'description',
        'quantity',
        'unit',
        'unit_price',
        'reorder_level',
        'expiry_date',
        'batch_number',
        'supplier',
        'category',
        'classification',
        'status',
        'last_restocked_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'expiry_date' => 'date',
        'last_restocked_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'days_until_expiry',
        'expiry_status',
        'expiry_badge_color',
        'total_value'
    ];

    // ========== BOOLEAN CHECKS ==========

    /**
     * Determine if the inventory item is low on stock
     */
    public function isLowStock(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    /**
     * Determine if the inventory item is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if drug is expiring soon
     */
    public function isExpiringSoon($days = 90): bool
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(Carbon::now()) <= $days;
    }

    /**
     * Check if drug is critical (expires within 30 days)
     */
    public function isCritical(): bool
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(Carbon::now()) <= 30;
    }

    /**
     * Check if drug has no expiry date set
     */
    public function hasNoExpiryDate(): bool
    {
        return is_null($this->expiry_date);
    }

    // ========== CALCULATIONS ==========

    /**
     * Calculate the total value of this inventory item
     */
    public function getTotalValueAttribute(): float
    {
        return $this->quantity * $this->unit_price;
    }

    /**
     * Get days until expiry
     */
    public function getDaysUntilExpiryAttribute()
    {
        if (!$this->expiry_date) {
            return null;
        }
        if ($this->isExpired()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->expiry_date);
    }

    /**
     * Get days overdue (for expired drugs)
     */
    public function getDaysOverdueAttribute()
    {
        if (!$this->expiry_date || !$this->isExpired()) {
            return null;
        }
        return $this->expiry_date->diffInDays(Carbon::now());
    }

    // ========== STATUS METHODS ==========

    /**
     * Get expiry status (critical, warning, notice, good, expired)
     */
    public function getExpiryStatusAttribute()
    {
        if (!$this->expiry_date) {
            return 'no_date';
        }
        if ($this->isExpired()) {
            return 'expired';
        }
        
        $days = $this->days_until_expiry;
        
        if ($days <= 30) return 'critical';
        if ($days <= 60) return 'warning';
        if ($days <= 90) return 'notice';
        return 'good';
    }

    /**
     * Get expiry badge color
     */
    public function getExpiryBadgeColorAttribute()
    {
        return match($this->expiry_status) {
            'expired' => 'red',
            'critical' => 'darkred',
            'warning' => 'orange',
            'notice' => 'yellow',
            'good' => 'green',
            default => 'gray',
        };
    }

    /**
     * Get status badge for stock level
     */
    public function getStockStatusAttribute()
    {
        if ($this->quantity <= 0) return 'out_of_stock';
        if ($this->quantity <= $this->reorder_level) return 'low_stock';
        return 'in_stock';
    }

    /**
     * Get stock badge color
     */
    public function getStockBadgeColorAttribute()
    {
        return match($this->stock_status) {
            'out_of_stock' => 'red',
            'low_stock' => 'orange',
            'in_stock' => 'green',
            default => 'gray',
        };
    }

    // ========== SCOPES ==========

    /**
     * Scope to get expired items (most recently expired first)
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
                     ->where('expiry_date', '<', now())
                     ->orderBy('expiry_date', 'desc');
    }

    /**
     * Scope to get expiring soon items (ordered by nearest expiry first)
     */
    public function scopeExpiringSoon($query, $days = 90)
    {
        return $query->whereNotNull('expiry_date')
                     ->where('expiry_date', '<=', Carbon::now()->addDays($days))
                     ->where('expiry_date', '>', Carbon::now())
                     ->where('quantity', '>', 0)
                     ->orderBy('expiry_date', 'asc');
    }

    /**
     * Scope to get critical items (expire within 30 days)
     */
    public function scopeCritical($query)
    {
        return $query->whereNotNull('expiry_date')
                     ->where('expiry_date', '<=', Carbon::now()->addDays(30))
                     ->where('expiry_date', '>', Carbon::now());
    }

    /**
     * Scope to get non-expired items
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>', now());
        });
    }

    /**
     * Scope to get items expiring this month
     */
    public function scopeExpiringThisMonth($query)
    {
        return $query->whereNotNull('expiry_date')
                     ->whereBetween('expiry_date', [
                         Carbon::now()->startOfMonth(),
                         Carbon::now()->endOfMonth()
                     ]);
    }

    /**
     * Scope to get items expiring next month
     */
    public function scopeExpiringNextMonth($query)
    {
        return $query->whereNotNull('expiry_date')
                     ->whereBetween('expiry_date', [
                         Carbon::now()->addMonth()->startOfMonth(),
                         Carbon::now()->addMonth()->endOfMonth()
                     ]);
    }

    /**
     * Scope to order by expiry date (nearest first)
     */
    public function scopeOrderByNearestExpiry($query)
    {
        return $query->orderBy('expiry_date', 'asc');
    }

    /**
     * Scope to order by expiry date (farthest first)
     */
    public function scopeOrderByFarthestExpiry($query)
    {
        return $query->orderBy('expiry_date', 'desc');
    }

    /**
     * Scope to get active inventory items
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get inactive inventory items
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope to get inventory items that need restocking
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= reorder_level')
                     ->where('status', 'active');
    }

    /**
     * Scope to get out of stock items
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', '<=', 0);
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter by classification
     */
    public function scopeByClassification($query, $classification)
    {
        return $query->where('classification', $classification);
    }

    /**
     * Scope to filter by supplier
     */
    public function scopeBySupplier($query, $supplier)
    {
        return $query->where('supplier', $supplier);
    }

    // ========== RELATIONSHIPS ==========

    /**
     * Relation to all sales for this inventory item
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Relation to the latest sale for this inventory item
     */
    public function latestSale()
    {
        return $this->hasOne(Sale::class)->latestOfMany();
    }

    /**
     * Get total quantity sold
     */
    public function getTotalSoldAttribute()
    {
        return $this->sales()->sum('quantity');
    }

    /**
     * Get total revenue from this item
     */
    public function getTotalRevenueAttribute()
    {
        return $this->sales()->sum(\DB::raw('quantity * price'));
    }

    // ========== HELPER METHODS ==========

    /**
     * Get formatted expiry date
     */
    public function getFormattedExpiryDateAttribute()
    {
        if (!$this->expiry_date) {
            return 'Not set';
        }
        return $this->expiry_date->format('M d, Y');
    }

    /**
     * Get warning message based on expiry status
     */
    public function getExpiryWarningAttribute()
    {
        return match($this->expiry_status) {
            'expired' => "This drug has expired! Should be disposed immediately.",
            'critical' => "This drug expires in {$this->days_until_expiry} days! Use immediately.",
            'warning' => "This drug expires in {$this->days_until_expiry} days. Plan usage.",
            'notice' => "This drug expires in {$this->days_until_expiry} days. Monitor stock.",
            default => null,
        };
    }

    /**
     * Check if drug needs reordering
     */
    public function needsReorder(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    /**
     * Get reorder recommendation
     */
    public function getReorderRecommendationAttribute()
    {
        if ($this->needsReorder()) {
            $needed = ($this->reorder_level * 2) - $this->quantity;
            return "Order {$needed} more units to reach optimal stock level.";
        }
        return "Stock level is adequate.";
    }
}