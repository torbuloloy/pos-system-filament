<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;
    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string{
        return $this->getResource()::getUrl('index');
    }
    protected function afterCreate(): void
    {
        $product = Product::find($this->record->product_id);

        if ($product) {
            $product->increment('stock', $this->record->quantity);
        }
    }

    protected function getCreateFormAction(): Action
    {
        return Action::make('save')
            ->label('Create Purchase')
            ->button()
            ->color('success')
            ->submit('save');
    }
    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->label('Cancel')
            ->button()
            ->color('danger')
            ->url($this->getResource()::getUrl('index'));
    }
}
