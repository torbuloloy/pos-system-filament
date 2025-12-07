<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditSale extends EditRecord
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Sale')
                ->modalDescription('Are you sure you want to delete this sale? This action cannot be undone and will restore the stock.')
                ->modalSubmitActionLabel('Yes, delete it')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Sale deleted')
                        ->body('The sale has been deleted and stock has been restored.')
                ),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Sale updated')
            ->body('The sale has been updated successfully.')
            ->icon('heroicon-o-check-circle')
            ->duration(5000);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $total = 0;
        if (isset($data['saleItems'])) {
            foreach ($data['saleItems'] as $item) {
                $total += $item['subtotal'] ?? 0;
            }
        }

        $data['total'] = $total;
        $data['change'] = max(0, ($data['amount_paid'] ?? 0) - $total);

        return $data;
    }

    protected function getSaveFormAction(): Action
    {
        return Action::make('save')
            ->label('Update Sale')
            ->color('primary')
            ->icon('heroicon-o-check-circle')
            ->submit('save');
    }

    protected function getCancelFormAction(): Action
    {
        return Action::make('cancel')
            ->label('Cancel')
            ->icon('heroicon-o-x-circle')
            ->url($this->getResource()::getUrl('index'))
            ->color('danger');
    }

    protected function beforeSave(): void
    {
        // You can add validation or logic before saving
        // For example: check stock availability for updated quantities
    }

    protected function afterSave(): void
    {
        // You can add additional logic after sale is updated
    }
}
