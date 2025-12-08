<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'abbreviation',
        'is_base',
        'multiplier',
        'type',
    ];
    public function products()
    {
        return $this->hasMany(Product::class, 'base_unit_id');
    }

    public function productsForSale()
    {
        return $this->belongsToMany(Product::class, 'product_units')
            ->wherePivot('type', 'sell')
            ->withPivot('multiplier', 'price')
            ->withTimestamps();
    }

    public function productsForPurchase()
    {
        return $this->belongsToMany(Product::class, 'product_units')
            ->wherePivot('type', 'purchase')
            ->withPivot('multiplier', 'price')
            ->withTimestamps();
    }
}
