<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Filament\Resources\Sales\SaleResource;
use Filament\Actions;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Notifications\Notification;

class ViewSale extends ViewRecord
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->icon('heroicon-o-pencil-square'),

            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete Sale')
                ->modalDescription('Are you sure you want to delete this sale? Stock will be restored.')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Sale deleted')
                        ->body('The sale has been deleted and stock has been restored.')
                ),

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
