<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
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
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('barcode')
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('category.name')
                    ->numeric()
                    ->toggleable()
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->numeric()
                    ->toggleable()
                    ->label('Brand')
                    ->sortable(),
                TextColumn::make('unit.name')
                    ->numeric()
                    ->toggleable()
                    ->label('Unit')
                    ->sortable(),
                TextColumn::make('cost_price')
                    ->money('Php')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('selling_price')
                    ->money('Php')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('stock')
                    ->numeric()
                    ->toggleable()
                    ->sortable()
                    ->badge()
                    ->color(fn ($record) => match (true) {
                        $record->stock <= $record->reorder_level => 'danger',
                        $record->stock <= ($record->reorder_level * 1.5) => 'warning',
                        default => 'success',
                    }),

                TextColumn::make('reorder_level')
                    ->numeric()
                    ->alignCenter()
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
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
