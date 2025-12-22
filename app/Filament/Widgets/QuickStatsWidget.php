<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;

class QuickStatsWidget extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 2;

    protected function getStats(): array
    {
        $filters = $this->filters;
        $dates = $this->getDateRange($filters);

        // These stats are not affected by date filters (always current)
        $totalProducts = Product::count();
        $lowStockCount = Product::whereColumn('stock', '<=', 'reorder_level')->count();
        $totalCustomers = Customer::count();

        // These stats are affected by the date filter
        $newCustomersInPeriod = Customer::whereBetween('created_at', [$dates['start'], $dates['end']])->count();
        $avgTransaction = $this->getAverageTransaction($dates);
        $totalRevenue = Sale::whereBetween('sold_at', [$dates['start'], $dates['end']])->sum('total');

        $periodLabel = $this->getPeriodLabel($filters);

        return [
            Stat::make('Total Products', number_format($totalProducts))
                ->description($lowStockCount . ' products need restocking')
                ->descriptionIcon('heroicon-m-cube')
                ->color($lowStockCount > 0 ? 'warning' : 'success'),

            Stat::make('Total Customers', number_format($totalCustomers))
                ->description($newCustomersInPeriod . ' new ' . strtolower($periodLabel))
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Avg Transaction', '₱' . number_format($avgTransaction, 2))
                ->description('Average sale amount ' . strtolower($periodLabel))
                ->descriptionIcon('heroicon-m-calculator')
                ->color('success'),

            Stat::make($periodLabel . ' Revenue', '₱' . number_format($totalRevenue, 2))
                ->description('Total sales in period')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }

    protected function getAverageTransaction(array $dates): float
    {
        $count = Sale::whereBetween('sold_at', [$dates['start'], $dates['end']])->count();
        $total = Sale::whereBetween('sold_at', [$dates['start'], $dates['end']])->sum('total');
        return $count > 0 ? $total / $count : 0;
    }

    protected function getDateRange(?array $filters): array
    {
        $period = $filters['period'] ?? 'this_month';

        return match($period) {
            'today' => [
                'start' => now()->startOfDay(),
                'end' => now()->endOfDay(),
            ],
            'yesterday' => [
                'start' => now()->subDay()->startOfDay(),
                'end' => now()->subDay()->endOfDay(),
            ],
            'this_week' => [
                'start' => now()->startOfWeek(),
                'end' => now()->endOfWeek(),
            ],
            'last_week' => [
                'start' => now()->subWeek()->startOfWeek(),
                'end' => now()->subWeek()->endOfWeek(),
            ],
            'this_month' => [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth(),
            ],
            'last_month' => [
                'start' => now()->subMonth()->startOfMonth(),
                'end' => now()->subMonth()->endOfMonth(),
            ],
            'this_year' => [
                'start' => now()->startOfYear(),
                'end' => now()->endOfYear(),
            ],
            'custom' => [
                'start' => Carbon::parse($filters['start_date'] ?? now()->startOfMonth()),
                'end' => Carbon::parse($filters['end_date'] ?? now()),
            ],
            default => [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth(),
            ],
        };
    }

    protected function getPeriodLabel(?array $filters): string
    {
        $period = $filters['period'] ?? 'this_month';

        return match($period) {
            'today' => 'Today',
            'yesterday' => 'Yesterday',
            'this_week' => 'This Week',
            'last_week' => 'Last Week',
            'this_month' => 'This Month',
            'last_month' => 'Last Month',
            'this_year' => 'This Year',
            'custom' => 'Period',
            default => 'This Month',
        };
    }

    public function getColumns(): int | array | null
    {
        return [
            'default' => 1,
            'sm' => 1,
            'md' => 2,
        ];
    }
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }

}
