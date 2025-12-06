<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SaleItem extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relationships
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Accessors
    public function getDiscountAttribute(): float
    {
        if (!$this->product) {
            return 0;
        }

        $originalPrice = $this->product->selling_price;
        return max(0, ($originalPrice - $this->unit_price) * $this->quantity);
    }

    public function getProfitAttribute(): float
    {
        if (!$this->product) {
            return 0;
        }

        $costPrice = $this->product->cost_price;
        return ($this->unit_price - $costPrice) * $this->quantity;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return '₱' . number_format($this->subtotal, 2);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return '₱' . number_format($this->unit_price, 2);
    }

    // Boot method for model events
    protected static function booted(): void
    {
        // Automatically calculate subtotal before saving
        static::saving(function ($saleItem) {
            $saleItem->subtotal = $saleItem->quantity * $saleItem->unit_price;
        });

        // Validate stock and deduct when item is created
        static::creating(function ($saleItem) {
            $product = Product::find($saleItem->product_id);

            if ($product) {
                if ($product->stock < $saleItem->quantity) {
                    throw new \Exception(
                        "Insufficient stock for {$product->name}. Available: {$product->stock}, Required: {$saleItem->quantity}"
                    );
                }
            }
        });

        // Deduct stock after sale item is created
        static::created(function ($saleItem) {
            $product = Product::find($saleItem->product_id);
            if ($product) {
                $product->decrement('stock', $saleItem->quantity);
            }

            // Update sale total
            if ($saleItem->sale) {
                $saleItem->sale->recalculate();
            }
        });

        // Handle stock when updating sale item
        static::updating(function ($saleItem) {
            // Get original values
            $original = $saleItem->getOriginal();
            $product = Product::find($saleItem->product_id);
            $oldProduct = Product::find($original['product_id']);

            // If product changed or quantity changed, restore old stock
            if ($oldProduct && ($original['product_id'] != $saleItem->product_id || $original['quantity'] != $saleItem->quantity)) {
                $oldProduct->increment('stock', $original['quantity']);
            }
        });

        // Deduct new stock after update
        static::updated(function ($saleItem) {
            $product = Product::find($saleItem->product_id);
            if ($product) {
                // Check if we have enough stock
                if ($product->stock < $saleItem->quantity) {
                    throw new \Exception(
                        "Insufficient stock for {$product->name}. Available: {$product->stock}, Required: {$saleItem->quantity}"
                    );
                }
                $product->decrement('stock', $saleItem->quantity);
            }

            // Update sale total
            if ($saleItem->sale) {
                $saleItem->sale->recalculate();
            }
        });

        // Restore stock when sale item is deleted
        static::deleted(function ($saleItem) {
            $product = Product::find($saleItem->product_id);
            if ($product) {
                $product->increment('stock', $saleItem->quantity);
            }

            // Update sale total
            if ($saleItem->sale) {
                $saleItem->sale->recalculate();
            }
        });
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'product_id',
                'quantity',
                'unit_price',
                'subtotal'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function(string $eventName) {
                $productName = $this->product->name ?? 'Unknown Product';
                return "Sale item '{$productName}' has been {$eventName}";
            })
            ->useLogName('sale_item');
    }

    // Helper Methods
    public function calculateSubtotal(): float
    {
        return $this->quantity * $this->unit_price;
    }

    public function updateSubtotal(): void
    {
        $this->subtotal = $this->calculateSubtotal();
        $this->save();
    }

    public function hasDiscount(): bool
    {
        if (!$this->product) {
            return false;
        }

        return $this->unit_price < $this->product->selling_price;
    }

    public function isInStock(): bool
    {
        if (!$this->product) {
            return false;
        }

        return $this->product->stock >= $this->quantity;
    }
}
