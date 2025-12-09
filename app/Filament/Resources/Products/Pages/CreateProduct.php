<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use DB;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;
    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $additionalUnits = $data['additional_units'] ?? [];
        unset($data['additional_units']);

        // Create the product
        $product = static::getModel()::create($data);

        // Save additional units to pivot table
        if (!empty($additionalUnits)) {
            foreach ($additionalUnits as $unit) {
                DB::table('product_units')->insert([
                    'product_id' => $product->id,
                    'unit_id' => $unit['unit_id'],
                    'type' => $unit['type'],
                    'multiplier' => $unit['multiplier'],
                    'price' => $unit['price'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return $product;
    }
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Product created')
            ->body('The product has been created successfully.')
            ->sendToDatabase(auth()->user());
    }

    protected function getCreateFormAction(): Action
    {
        return Action::make()
            ->label('Create Product')
            ->submit('save');
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->label('Cancel')
            ->url($this->getResource()::getUrl('index'))
            ->color('danger');
    }
    protected function beforeCreate(): void
    {
        if (!session('owner_authenticated')) {
            Notification::make()
                ->title('Access Denied')
                ->body('You must authenticate as owner before adding products.')
                ->danger()
                ->send();

            abort(403);
        }
    }

}
