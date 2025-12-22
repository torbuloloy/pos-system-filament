<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ViewSale extends ViewRecord
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->icon('heroicon-o-pencil-square')
                ->visible(fn () => auth()->user()?->hasRole('admin')),

            Actions\DeleteAction::make()
                ->label('Void')
                ->visible(fn () => auth()->user()?->hasRole('admin'))
                ->requiresConfirmation()
                ->modalHeading('Void Sale - Admin Authorization Required')
                ->modalDescription('Are you sure you want to void this sale? Stock will be restored.')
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
                ->action(function (array $data, $record) {
                    // Verify admin credentials
                    $credentials = [
                        'email' => $data['admin_email'],
                        'password' => $data['admin_password'],
                    ];

                    // Use a separate guard check without logging in
                    if (!Auth::validate($credentials)) {
                        Notification::make()
                            ->danger()
                            ->title('Authentication Failed')
                            ->body('Invalid admin credentials.')
                            ->send();

                        return;
                    }

                    $admin = \App\Models\User::where('email', $data['admin_email'])->first();

                    if (!$admin || !$admin->hasRole('admin')) {
                        Notification::make()
                            ->danger()
                            ->title('Unauthorized')
                            ->body('Only administrators can void sales.')
                            ->send();

                        return;
                    }

                    $record->delete();

                    Notification::make()
                        ->success()
                        ->title('Sale voided')
                        ->body('The sale has been voided and stock has been restored.')
                        ->send();
                }),
            Actions\Action::make('print_receipt')
                ->label('Print Receipt')
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->action(function () {
                    // Add your receipt printing logic here
                    Notification::make()
                        ->info()
                        ->title('Print Receipt')
                        ->body('Receipt printing feature coming soon!')
                        ->send();
                }),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sale Information')
                    ->schema([
                        TextEntry::make('invoice_number')
                            ->copyable()
                            ->icon('heroicon-o-document-text')
                            ->weight('bold'),

                        TextEntry::make('customer.name')
                            ->default('Walk-in Customer')
                            ->icon('heroicon-o-user'),

                        TextEntry::make('user.name')
                            ->label('Cashier')
                            ->icon('heroicon-o-user-circle'),

                        TextEntry::make('payment_method')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'cash' => 'success',
                                'card' => 'info',
                                'gcash' => 'warning',
                                default => 'gray',
                            }),

                        TextEntry::make('sold_at')
                            ->dateTime('F d, Y h:i A')
                            ->icon('heroicon-o-clock'),
                    ])
                    ->columns(2),

                Section::make('Sale Items')
                    ->schema([
                        RepeatableEntry::make('saleItems')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Product')
                                    ->weight('semibold'),

                                TextEntry::make('product.sku')
                                    ->label('SKU')
                                    ->placeholder('N/A'),

                                TextEntry::make('quantity')
                                    ->suffix(' pcs')
                                    ->alignCenter(),

                                TextEntry::make('unit_price')
                                    ->money('PHP')
                                    ->alignEnd(),

                                TextEntry::make('subtotal')
                                    ->money('PHP')
                                    ->weight('bold')
                                    ->alignEnd(),
                            ])
                            ->columns(5)
                            ->columnSpanFull(),
                    ])
                    ->icon('heroicon-o-shopping-bag'),

                Section::make('Payment Summary')
                    ->schema([
                        TextEntry::make('total')
                            ->money('PHP')
                            ->size('lg')
                            ->weight('bold')
                            ->color('success'),

                        TextEntry::make('amount_paid')
                            ->money('PHP')
                            ->weight('semibold'),

                        TextEntry::make('change')
                            ->money('PHP')
                            ->weight('semibold')
                            ->color('warning'),

                        TextEntry::make('notes')
                            ->columnSpanFull()
                            ->placeholder('No notes')
                            ->markdown(),
                    ])
                    ->icon('heroicon-o-banknotes'),
            ]);
    }
}
