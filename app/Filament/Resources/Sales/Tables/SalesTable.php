<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('customer.name')
                    ->searchable()
                    ->sortable()
                    ->default('Walk-in Customer')
                    ->placeholder('Walk-in'),

                TextColumn::make('user.name')
                    ->label('Cashier')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('saleItems_count')
                    ->label('Items')
                    ->counts('saleItems')
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('total')
                    ->money('PHP')
                    ->sortable()
                    ->weight('semibold')
                    ->summarize([
                        \Filament\Tables\Columns\Summarizers\Sum::make()
                            ->money('PHP')
                            ->label('Total Sales'),
                    ]),

                TextColumn::make('amount_paid')
                    ->money('PHP')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('change')
                    ->money('PHP')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'cash' => 'success',
                        'card' => 'info',
                        'gcash' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('sold_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->since()
                    ->toggleable()
                    ->description(fn ($record) => $record->sold_at->format('M d, Y')),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sold_at', 'desc')
            ->filters([
                SelectFilter::make('payment_method')
                    ->options([
                        'cash' => 'Cash',
                        'card' => 'Card',
                        'gcash' => 'GCash',
                    ])
                    ->native(false),

                SelectFilter::make('customer')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),

                SelectFilter::make('user')
                    ->relationship('user', 'name')
                    ->label('Cashier')
                    ->searchable()
                    ->preload()
                    ->native(false),

                Filter::make('sold_at')
                    ->form([
                        DatePicker::make('sold_from')
                            ->label('Sold from')
                            ->native(false),
                        DatePicker::make('sold_until')
                            ->label('Sold until')
                            ->native(false),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['sold_from'],
                                fn ($q) => $q->whereDate('sold_at', '>=', $data['sold_from'])
                            )
                            ->when(
                                $data['sold_until'],
                                fn ($q) => $q->whereDate('sold_at', '<=', $data['sold_until'])
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if ($data['sold_from'] ?? null) {
                            $indicators[] = 'Sold from ' . \Carbon\Carbon::parse($data['sold_from'])->toFormattedDateString();
                        }

                        if ($data['sold_until'] ?? null) {
                            $indicators[] = 'Sold until ' . \Carbon\Carbon::parse($data['sold_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                ViewAction::make(),
                //EditAction::make(),
                //DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No sales yet')
            ->emptyStateDescription('Create your first sale to get started.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }
}
