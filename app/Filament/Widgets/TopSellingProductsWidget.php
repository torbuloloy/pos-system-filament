<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopSellingProductsWidget extends TableWidget
{
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public int $limit = 5; // Default to 5

    public function table(Table $table): Table
    {
        return $table
            ->heading('🔥 Top Selling Products (Last 30 Days)')
            ->description('Best performing products based on quantity sold')
            ->query(
                Product::query()
                    ->select('products.*')
                    ->selectRaw('COALESCE(SUM(sale_items.quantity), 0) as total_sold')
                    ->selectRaw('COALESCE(SUM(sale_items.subtotal), 0) as total_revenue')
                    ->join('sale_items', 'products.id', '=', 'sale_items.product_id') // Changed to join instead of leftJoin
                    ->join('sales', function($join) {
                        $join->on('sale_items.sale_id', '=', 'sales.id')
                            ->where('sales.sold_at', '>=', now()->subDays(30));
                    })
                    ->groupBy('products.id')
                    ->havingRaw('SUM(sale_items.quantity) > 0') // Only show products with sales
                    ->orderByDesc('total_sold')
                    ->limit($this->limit)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-o-fire')
                    ->iconColor('danger'),

                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('total_sold')
                    ->label('Units Sold')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state) => number_format($state)),

                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Revenue')
                    ->money('PHP')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Current Stock')
                    ->badge()
                    ->formatStateUsing(fn ($record) => $record->stock . ' ' . ($record->unit?->abbreviation ?? ''))
                    ->color(fn ($record) => match (true) {
                        $record->stock <= $record->reorder_level => 'danger',
                        $record->stock <= ($record->reorder_level * 1.5) => 'warning',
                        default => 'success',
                    }),

                Tables\Columns\TextColumn::make('selling_price')
                    ->money('PHP'),
            ])
            ->headerActions([
                Action::make('toggleLimit')
                    ->label(fn () => $this->limit === 5 ? 'Show Top 10' : 'Show Top 5')
                    ->icon(fn () => $this->limit === 5 ? 'heroicon-o-chevron-double-down' : 'heroicon-o-chevron-double-up')
                    ->color('primary')
                    ->action(function () {
                        $this->limit = $this->limit === 5 ? 10 : 5;
                    }),
            ])
            ->searchable(false)
            ->emptyStateHeading('No sales data yet')
            ->emptyStateDescription('Start making sales to see top performers here.')
            ->emptyStateIcon('heroicon-o-chart-bar');
    }
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }

}
