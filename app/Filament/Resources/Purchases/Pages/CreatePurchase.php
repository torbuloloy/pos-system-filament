<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function afterCreate(): void
    {
        foreach ($this->record->items as $item) {

            $product = $item->product;

            $product->stock += $item->quantity;

            $product->save();
        }
    }

}
