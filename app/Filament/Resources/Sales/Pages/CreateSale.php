<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;
    protected static bool $canCreateAnother = false;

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
