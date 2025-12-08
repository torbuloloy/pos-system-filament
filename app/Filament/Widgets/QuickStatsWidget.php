<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuickStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 2;

    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'reorder_level')->count();
        $totalCustomers = Customer::count();
        $newCustomersThisMonth = Customer::whereMonth('created_at', now()->month)->count();

        return [
            Stat::make('Total Products', number_format($totalProducts))
                ->description($lowStockCount . ' products need restocking')
                ->descriptionIcon('heroicon-m-cube')
                ->color($lowStockCount > 0 ? 'warning' : 'success'),

            Stat::make('Total Customers', number_format($totalCustomers))
                ->description($newCustomersThisMonth . ' new this month')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Avg Transaction', '₱' . number_format($this->getAverageTransaction(), 2))
                ->description('Average sale amount')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('success'),

            Stat::make('Total Revenue', '₱' . number_format(Sale::sum('total'), 2))
                ->description('All-time sales')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }

    protected function getAverageTransaction(): float
    {
        $count = Sale::count();
        return $count > 0 ? Sale::sum('total') / $count : 0;
    }

    public function getColumns(): int| array|null
    {
        return [
            'default' => 1,
            'sm' => 1,
            'md' => 2,  // 2 columns on medium screens and up
        ];
    }
}
