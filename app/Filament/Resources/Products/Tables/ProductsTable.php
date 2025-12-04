<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('barcode')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->numeric()
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->numeric()
                    ->label('Brand')
                    ->sortable(),
                TextColumn::make('unit.name')
                    ->numeric()
                    ->label('Unit')
                    ->sortable(),
                TextColumn::make('cost_price')
                    ->money('Php')
                    ->sortable(),
                TextColumn::make('selling_price')
                    ->money('Php')
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($record) => match (true) {
                        $record->stock <= $record->reorder_level => 'danger',
                        $record->stock <= ($record->reorder_level * 1.5) => 'warning',
                        default => 'success',
                    }),

                TextColumn::make('reorder_level')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([

            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
