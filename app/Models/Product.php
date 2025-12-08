<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Product extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'category_id',
        'brand_id',
        'base_unit_id',
        'purchase_unit_id',
        'selling_unit_id',
        'cost_price',
        'selling_price',
        'stock',
        'reorder_level',
        'description'
    ];

    protected $casts = [
        'stock' => 'decimal:4',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function baseUnit()
    {
        return $this->belongsTo(Unit::class, 'base_unit_id');
    }

    public function purchaseUnit()
    {
        return $this->belongsTo(Unit::class, 'purchase_unit_id');
    }

    public function sellingUnit()
    {
        return $this->belongsTo(Unit::class, 'selling_unit_id');
    }

    public function saleUnits()
    {
        return $this->belongsToMany(Unit::class, 'product_units')
            ->wherePivot('type', 'sell')
            ->withPivot('multiplier', 'price')
            ->withTimestamps();
    }

    public function purchaseUnits()
    {
        return $this->belongsToMany(Unit::class, 'product_units')
            ->wherePivot('type', 'purchase')
            ->withPivot('multiplier', 'price')
            ->withTimestamps();
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // ========================================
    // UNIT CONVERSION METHODS
    // ========================================

    /**
     * Convert quantity from given unit to base unit
     *
     * @param float $quantity - The quantity to convert
     * @param int $fromUnitId - The unit ID to convert from
     * @return float - Quantity in base unit
     */
    public function convertToBaseUnit(float $quantity, int $fromUnitId): float
    {
        // If already in base unit, no conversion needed
        if ($fromUnitId == $this->base_unit_id) {
            return $quantity;
        }

        // Check if it's purchase_unit_id or selling_unit_id
        if ($fromUnitId == $this->purchase_unit_id) {
            $unit = $this->purchaseUnit;
            return $quantity * $unit->multiplier;
        }

        if ($fromUnitId == $this->selling_unit_id) {
            $unit = $this->sellingUnit;
            return $quantity * $unit->multiplier;
        }

        // Check in pivot table (product_units)
        $pivotUnit = $this->saleUnits()
            ->wherePivot('unit_id', $fromUnitId)
            ->first();

        if ($pivotUnit) {
            return $quantity * $pivotUnit->pivot->multiplier;
        }

        $pivotUnit = $this->purchaseUnits()
            ->wherePivot('unit_id', $fromUnitId)
            ->first();

        if ($pivotUnit) {
            return $quantity * $pivotUnit->pivot->multiplier;
        }

        throw new \Exception("Unit conversion not found for unit ID: {$fromUnitId}");
    }

    /**
     * Convert quantity from base unit to given unit
     *
     * @param float $quantity - The quantity in base unit
     * @param int $toUnitId - The unit ID to convert to
     * @return float - Quantity in target unit
     */
    public function convertFromBaseUnit(float $quantity, int $toUnitId): float
    {
        // If already in base unit, no conversion needed
        if ($toUnitId == $this->base_unit_id) {
            return $quantity;
        }

        // Check if it's purchase_unit_id or selling_unit_id
        if ($toUnitId == $this->purchase_unit_id) {
            $unit = $this->purchaseUnit;
            return $quantity / $unit->multiplier;
        }

        if ($toUnitId == $this->selling_unit_id) {
            $unit = $this->sellingUnit;
            return $quantity / $unit->multiplier;
        }

        // Check in pivot table
        $pivotUnit = $this->saleUnits()
            ->wherePivot('unit_id', $toUnitId)
            ->first();

        if ($pivotUnit) {
            return $quantity / $pivotUnit->pivot->multiplier;
        }

        $pivotUnit = $this->purchaseUnits()
            ->wherePivot('unit_id', $toUnitId)
            ->first();

        if ($pivotUnit) {
            return $quantity / $pivotUnit->pivot->multiplier;
        }

        throw new \Exception("Unit conversion not found for unit ID: {$toUnitId}");
    }

    /**
     * Get stock in a specific unit
     *
     * @param int $unitId - The unit ID to display stock in
     * @return float - Stock quantity in specified unit
     */
    public function getStockInUnit(int $unitId): float
    {
        return $this->convertFromBaseUnit($this->stock, $unitId);
    }

    /**
     * Add stock (for purchases)
     *
     * @param float $quantity - Quantity to add
     * @param int $unitId - Unit of the quantity
     * @return void
     */
    public function addStock(float $quantity, int $unitId): void
    {
        $quantityInBaseUnit = $this->convertToBaseUnit($quantity, $unitId);
        $this->increment('stock', $quantityInBaseUnit);

        activity('inventory')
            ->performedOn($this)
            ->log("Added {$quantity} units (Unit ID: {$unitId}) to stock. Base unit stock increased by {$quantityInBaseUnit}");
    }

    /**
     * Deduct stock (for sales)
     *
     * @param float $quantity - Quantity to deduct
     * @param int $unitId - Unit of the quantity
     * @return void
     * @throws \Exception if insufficient stock
     */
    public function deductStock(float $quantity, int $unitId): void
    {
        $quantityInBaseUnit = $this->convertToBaseUnit($quantity, $unitId);

        if ($this->stock < $quantityInBaseUnit) {
            throw new \Exception("Insufficient stock. Available: {$this->stock} (base unit), Requested: {$quantityInBaseUnit} (base unit)");
        }

        $this->decrement('stock', $quantityInBaseUnit);

        activity('inventory')
            ->performedOn($this)
            ->log("Deducted {$quantity} units (Unit ID: {$unitId}) from stock. Base unit stock decreased by {$quantityInBaseUnit}");
    }

    /**
     * Check if product is low on stock
     *
     * @return bool
     */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->reorder_level;
    }

    /**
     * Get available stock in selling unit
     *
     * @return float
     */
    public function getAvailableStockForSale(): float
    {
        return $this->convertFromBaseUnit($this->stock, $this->selling_unit_id);
    }

    // Activity Log
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'name',
                'sku',
                'barcode',
                'cost_price',
                'selling_price',
                'stock',
                'reorder_level',
                'category_id',
                'brand_id',
                'base_unit_id',
                'purchase_unit_id',
                'selling_unit_id'
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Product '{$this->name}' has been {$eventName}")
            ->useLogName('product');
    }
}
