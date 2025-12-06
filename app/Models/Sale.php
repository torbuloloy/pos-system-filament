<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Sale extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'invoice_number',
        'user_id',
        'customer_id',
        'total',
        'amount_paid',
        'change',
        'payment_method',
        'notes',
        'sold_at',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'change' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    // Accessors & Computed Properties
    public function getIsPaidAttribute(): bool
    {
        return $this->amount_paid >= $this->total;
    }

    public function getItemsCountAttribute(): int
    {
        return $this->saleItems->sum('quantity');
    }

    public function getPaymentStatusAttribute(): string
    {
        if ($this->amount_paid >= $this->total) {
            return 'paid';
        } elseif ($this->amount_paid > 0) {
            return 'partial';
        }
        return 'unpaid';
    }

    // Scopes for filtering
    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('sold_at', today());
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('sold_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth(Builder $query): Builder
    {
        return $query->whereMonth('sold_at', now()->month)
            ->whereYear('sold_at', now()->year);
    }

    public function scopeByPaymentMethod(Builder $query, string $method): Builder
    {
        return $query->where('payment_method', $method);
    }

    public function scopeByCustomer(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeByCashier(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    // Boot method for model events
    protected static function booted(): void
    {
        // Generate invoice number if not provided
        static::creating(function ($sale) {
            if (empty($sale->invoice_number)) {
                $sale->invoice_number = 'INV-' . strtoupper(uniqid());
            }
        });

        // Update product stock after sale is created
        static::created(function ($sale) {
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->decrement('stock', $item->quantity);
                }
            }
        });

        // Handle stock adjustments when sale is deleted
        static::deleting(function ($sale) {
            // Return stock when sale is deleted
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Delete related sale items
            $sale->saleItems()->delete();
        });

        // Handle stock updates when sale is being updated
        static::updating(function ($sale) {
            // Get original sale items before update
            $originalSale = static::find($sale->id);

            if ($originalSale) {
                // Restore stock from original items
                foreach ($originalSale->saleItems as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            }
        });

        // Deduct stock for updated items
        static::updated(function ($sale) {
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->decrement('stock', $item->quantity);
                }
            }
        });
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'invoice_number',
                'customer_id',
                'total',
                'amount_paid',
                'change',
                'payment_method',
                'sold_at'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Sale {$this->invoice_number} has been {$eventName}")
            ->useLogName('sale');
    }

    // Helper Methods
    public function calculateTotal(): float
    {
        return $this->saleItems->sum('subtotal');
    }

    public function calculateChange(): float
    {
        return max(0, $this->amount_paid - $this->total);
    }

    public function recalculate(): void
    {
        $this->total = $this->calculateTotal();
        $this->change = $this->calculateChange();
        $this->save();
    }

    // Format helpers for display
    public function getFormattedTotalAttribute(): string
    {
        return '₱' . number_format($this->total, 2);
    }

    public function getFormattedAmountPaidAttribute(): string
    {
        return '₱' . number_format($this->amount_paid, 2);
    }

    public function getFormattedChangeAttribute(): string
    {
        return '₱' . number_format($this->change, 2);
    }
}
