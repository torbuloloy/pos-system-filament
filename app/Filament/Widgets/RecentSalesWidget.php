<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentSalesWidget extends TableWidget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('📋 Recent Sales')
            ->description('Latest transactions')
            ->query(
                Sale::query()
                    ->latest('sold_at')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->searchable()
                    ->copyable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('customer.name')
                    ->default('Walk-in Customer')
                    ->searchable()
                    ->icon('heroicon-o-user'),

                Tables\Columns\TextColumn::make('saleItems')
                    ->label('Items')
                    ->formatStateUsing(fn ($record) => $record->saleItems->count() . ' items')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('total')
                    ->money('PHP')
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'card' => 'info',
                        'gcash' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('sold_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Cashier')
                    ->badge()
                    ->color('gray'),
            ])
            ->actions([
                Action::make('view')
                    ->icon('heroicon-o-eye')
                    //->url(fn (Sale $record): string => route('filament.admin.resources.sales.view', $record)),
            ])
            ->emptyStateHeading('No sales yet')
            ->emptyStateDescription('Recent transactions will appear here.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }

}
