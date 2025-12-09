<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Hash;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('add_product')
                ->label('Add Product')
                ->modalHeading('Owner Authentication Required')
                ->modalIcon('heroicon-o-shield-exclamation')
                ->modalIconColor('danger')
                ->modalHeading('Admin Authentication Required')
                ->modalWidth('md')
                ->modalAlignment('center')
                ->modalDescription('Please enter owner credentials to add a new product.')
                ->form([
                    TextInput::make('admin_email')
                        ->label('Admin Email')
                        ->email()
                        ->required()
                        ->autofocus(),
                    TextInput::make('admin_password')
                        ->label('Admin Password')
                        ->password()
                        ->required()
                        ->revealable(),
                ])
                ->modalSubmitActionLabel('Authenticate')
                ->modalFooterActionsAlignment('center')
                ->modalSubmitAction(fn ($action) => $action->color('danger'))
                ->action(function (array $data) {
                    $owner = \App\Models\User::where('email', $data['admin_email'])
                        ->where('role', 'admin')
                        ->first();

                    if (!$owner || !\Hash::check($data['admin_password'], $owner->password)) {
                        Notification::make()
                            ->title('Authentication Failed')
                            ->body('Invalid admin credentials. Please try again.')
                            ->danger()
                            ->send();

                        return null;
                    }

                    session(['owner_authenticated' => true, 'owner_authenticated_at' => now()]);

                    Notification::make()
                        ->title('Authentication Successful')
                        ->body('Redirecting to product creation form...')
                        ->success()
                        ->send();

                    return redirect(ProductResource::getUrl('create'));
                }),
        ];
    }

}
