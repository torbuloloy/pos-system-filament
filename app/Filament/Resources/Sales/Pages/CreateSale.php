<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;
    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $total = 0;
        if (isset($data['saleItems']) && is_array($data['saleItems'])) {
            foreach ($data['saleItems'] as $item) {
                $total += $item['subtotal'] ?? 0;
            }
        }

        $data['total'] = $total;
        $data['change'] = ($data['amount_paid'] ?? 0) - $total;

        return $data;
    }
//    protected function afterCreate(): void
//    {
//        foreach ($this->record->saleItems as $item) {
//            $product = Product::find($item->product_id);
//
//            if ($product) {
//                $product->decrement('stock', $item->quantity);
//            }
//        }
//    }
    protected function getCreateFormAction(): Action
    {
        return Action::make('create')
           ->label('Complete Sale')
            ->submit('create');
    }
    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->label('Cancel Sale')
            ->color('danger')
            ->url($this->getResource()::getUrl('index'));
    }

}
