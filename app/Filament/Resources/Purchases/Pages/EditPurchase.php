<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditPurchase extends EditRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function afterSave(): void
    {

        foreach ($this->record->getOriginal('items') ?? [] as $oldItem) {
            $product = $oldItem->product;
            $product->stock -= $oldItem->quantity;
            $product->save();
        }

        foreach ($this->record->items as $item) {
            $product = $item->product;
            $product->stock += $item->quantity;
            $product->save();
        }
    }

    public static function afterUpdate(Model $record): void
    {
        $originalQuantity = $record->getOriginal('quantity');
        $newQuantity = $record->quantity;

        $difference = $newQuantity - $originalQuantity;

        $product = Product::find($record->product_id);
        if ($product && $difference != 0) {
            $product->increment('stock', $difference);
        }
    }

}
