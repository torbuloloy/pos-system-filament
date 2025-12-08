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
        // Calculate total from sale items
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

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $record = static::getModel()::create([
            'invoice_number' => $data['invoice_number'],
            'customer_id' => $data['customer_id'] ?? null,
            'payment_method' => $data['payment_method'],
            'user_id' => $data['user_id'],
            'sold_at' => $data['sold_at'],
            'total' => $data['total'],
            'amount_paid' => $data['amount_paid'],
            'change' => $data['change'],
            'notes' => $data['notes'] ?? null,
        ]);

        // Now create sale items and update stock (only once per product)
        if (isset($data['saleItems']) && is_array($data['saleItems'])) {
            foreach ($data['saleItems'] as $item) {
                // Create the sale item
                $record->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Update product stock ONCE
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->stock = $product->stock - $item['quantity'];
                    $product->save(); // This triggers activity log once
                }
            }
        }

        return $record;
    }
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
