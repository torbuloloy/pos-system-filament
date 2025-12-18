<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Exceptions\Halt;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;
    protected static bool $canCreateAnother = false;

    /**
     * @throws Halt
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['saleItems']) || count($data['saleItems']) === 0) {
            \Filament\Notifications\Notification::make()
                ->danger()
                ->title('Cart is Empty')
                ->body('Please add at least one product to the cart before creating a sale.')
                ->persistent()
                ->send();

            $this->halt();
        }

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

        // Now create sale items and update stock
        if (isset($data['saleItems']) && is_array($data['saleItems'])) {
            foreach ($data['saleItems'] as $item) {
                // Create the sale item with unit_id
                $record->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'unit_id' => $item['unit_id'], // Add this line
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Update product stock based on the unit
                $product = Product::find($item['product_id']);
                if ($product) {
                    // Convert quantity from sale unit to base unit
                    $quantityInBaseUnit = $product->convertToBaseUnit(
                        $item['quantity'],
                        $item['unit_id']
                    );

                    $product->stock = $product->stock - $quantityInBaseUnit;
                    $product->save();
                }
            }
        }

        return $record;
    }

    protected function afterCreate(): void
    {
        $receiptUrl = url('/admin/receipts/' . $this->record->id);

        $this->js(<<<JS
            window.open(
                '{$receiptUrl}',
                'Receipt',
                'width=300,height=600,scrollbars=yes'
            );
        JS);
    }
    protected function getCreateFormAction(): Action
    {
        return Action::make('create')
            ->label('Complete Sale')
            ->submit('create')
            ->requiresConfirmation(function () {
                $data = $this->form->getState();
                return !empty($data['saleItems']) && count($data['saleItems']) > 0;
            })
            ->modalHeading('Complete Sale?')
            ->modalDescription(function () {
                $data = $this->form->getState();
                $itemCount = count($data['saleItems'] ?? []);
                $total = $data['total'] ?? 0;
                return "You are about to complete a sale with {$itemCount} item(s) for a total of ₱" . number_format($total, 2);
            })
            ->modalSubmitActionLabel('Complete Sale');
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->label('Cancel Sale')
            ->color('danger')
            ->url($this->getResource()::getUrl('index'));
    }

    protected function getRedirectUrl(): string
    {
        // For cashiers, stay on the create page
        if (auth()->user()->hasRole('cashier')) {
            return static::getResource()::getUrl('create');
        }

        // For others, redirect to list page
        return static::getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Sale completed successfully!';
    }


}
