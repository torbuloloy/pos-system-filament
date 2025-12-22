<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockProductsWidget extends TableWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('⚠️ Low Stock Products')
            ->description('Products at or below reorder level')
            ->query(
                Product::query()
                    ->with(['sellingUnit', 'baseUnit'])
                    ->whereColumn('stock', '<=', 'reorder_level')
                    ->orderBy('stock', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('stock')
                    ->badge()
                    ->formatStateUsing(function ($record) {
                        $abbr = $record->baseUnit?->abbreviation ?? '';

                        return "{$record->stock} {$abbr}";
                    })
                    ->color(fn ($record) => match (true) {
                        $record->stock == 0 => 'danger',
                        $record->stock <= $record->reorder_level => 'danger',
                        default => 'success',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('reorder_level')
                    ->label('Reorder At')
                    ->formatStateUsing(fn ($record) =>
                        $record->reorder_level . ' ' . ($record->unit?->abbreviation ?? '')
                    )
                    ->sortable(),

                Tables\Columns\TextColumn::make('selling_price')
                    ->money('PHP')
                    ->sortable(),
            ])
            ->searchable(false)
            ->emptyStateHeading('All products have sufficient stock')
            ->emptyStateDescription('No products are currently below their reorder level.')
            ->emptyStateIcon('heroicon-o-check-circle');

    }
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }

}
