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
        'unit_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'decimal:4', // Changed to decimal for fractional quantities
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

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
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
        // Before saving: update subtotal
        static::saving(function ($item) {
            $item->subtotal = $item->quantity * $item->unit_price;
        });

        // Creating → Check stock using product conversion method
        static::creating(function ($item) {
            $product = Product::find($item->product_id);

            if (!$product) {
                throw new \Exception("Product not found");
            }

            // ✅ FIXED: Use product's conversion method
            $quantityInBaseUnit = $product->convertToBaseUnit($item->quantity, $item->unit_id);

            if ($product->stock < $quantityInBaseUnit) {
                $availableInUnit = $product->getStockInUnit($item->unit_id);
                throw new \Exception(
                    "Insufficient stock! Available: " .
                    number_format($availableInUnit, 2) .
                    " " . Unit::find($item->unit_id)?->name
                );
            }
        });

        // After create → Deduct stock using product method
        static::created(function ($item) {
            $product = Product::find($item->product_id);

            if ($product) {
                // ✅ FIXED: Use product's deductStock method
                $product->deductStock($item->quantity, $item->unit_id);
            }

            if ($item->sale) {
                $item->sale->recalculate();
            }
        });

        // Updating (tight conversion handling)
        static::updating(function ($item) {
            $original = $item->getOriginal();

            $oldProduct = Product::find($original['product_id']);
            $newProduct = Product::find($item->product_id);

            if (!$oldProduct || !$newProduct) {
                throw new \Exception("Product not found");
            }

            // ✅ FIXED: Restore old stock using product method
            $oldProduct->addStock($original['quantity'], $original['unit_id']);

            // ✅ FIXED: Check new stock using product method
            $newQuantityInBaseUnit = $newProduct->convertToBaseUnit($item->quantity, $item->unit_id);

            if ($newProduct->stock < $newQuantityInBaseUnit) {
                $availableInUnit = $newProduct->getStockInUnit($item->unit_id);
                throw new \Exception(
                    "Insufficient stock for updated item! Available: " .
                    number_format($availableInUnit, 2) .
                    " " . Unit::find($item->unit_id)?->name
                );
            }

            // ✅ FIXED: Deduct new stock using product method
            $newProduct->deductStock($item->quantity, $item->unit_id);
        });

        // Deleting → Return stock using product method
        static::deleted(function ($item) {
            $product = Product::find($item->product_id);

            if ($product) {
                // ✅ FIXED: Use product's addStock method to return stock
                $product->addStock($item->quantity, $item->unit_id);
            }

            if ($item->sale) {
                $item->sale->recalculate();
            }
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'product_id',
                'quantity',
                'unit_id',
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

        // ✅ FIXED: Check stock using product conversion method
        try {
            $quantityInBaseUnit = $this->product->convertToBaseUnit($this->quantity, $this->unit_id);
            return $this->product->stock >= $quantityInBaseUnit;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get the quantity in base unit
     */
    public function getQuantityInBaseUnit(): float
    {
        if (!$this->product) {
            return 0;
        }

        return $this->product->convertToBaseUnit($this->quantity, $this->unit_id);
    }
}
