<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use DB;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Load existing additional units from pivot table
        $product = $this->record;

        $additionalUnits = [];

        // Get sale units
        foreach ($product->saleUnits as $unit) {
            $additionalUnits[] = [
                'unit_id' => $unit->id,
                'type' => 'sell',
                'multiplier' => $unit->pivot->multiplier,
                'price' => $unit->pivot->price,
            ];
        }

        // Get purchase units
        foreach ($product->purchaseUnits as $unit) {
            $additionalUnits[] = [
                'unit_id' => $unit->id,
                'type' => 'purchase',
                'multiplier' => $unit->multiplier,
                'price' => $unit->pivot->price,
            ];
        }

        $data['additional_units'] = $additionalUnits;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Extract additional_units before updating
        $additionalUnits = $data['additional_units'] ?? [];
        unset($data['additional_units']);

        // Update the product
        $record->update($data);

        // Sync additional units - remove old ones and add new ones
        DB::table('product_units')
            ->where('product_id', $record->id)
            ->delete();

        // Then attach new units
        if (!empty($additionalUnits)) {
            foreach ($additionalUnits as $unit) {
                DB::table('product_units')->insert([
                    'product_id' => $record->id,
                    'unit_id' => $unit['unit_id'],
                    'type' => $unit['type'],
                    'multiplier' => $unit['multiplier'],
                    'price' => $unit['price'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return $record;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Product updated successfully';
    }
}
