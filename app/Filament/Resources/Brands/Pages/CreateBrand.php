<?php

namespace App\Filament\Resources\Brands\Pages;

use App\Filament\Resources\Brands\BrandResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateBrand extends CreateRecord
{
    protected static string $resource = BrandResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        $user = auth()->user();

        return Notification::make()
            ->success()
            ->title('Brand created')
            ->body('New Brand created successfully.')
            ->sendToDatabase($user);
    }
}
