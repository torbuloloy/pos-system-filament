<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Sale;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class SalesOverviewWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $filters = $this->filters;
        $dates = $this->getDateRange($filters);

        // Get sales for the filtered period
        $currentPeriod = Sale::whereBetween('sold_at', [$dates['start'], $dates['end']])->sum('total');
        $currentCount = Sale::whereBetween('sold_at', [$dates['start'], $dates['end']])->count();

        // Get previous period for comparison
        $previousDates = $this->getPreviousPeriod($filters);
        $previousPeriod = Sale::whereBetween('sold_at', [$previousDates['start'], $previousDates['end']])->sum('total');
        $previousCount = Sale::whereBetween('sold_at', [$previousDates['start'], $previousDates['end']])->count();

        // Calculate percentage change
        $change = $previousPeriod > 0 ? (($currentPeriod - $previousPeriod) / $previousPeriod) * 100 : 0;

        // Get today's data (always show this regardless of filter)
        $today = Sale::whereDate('sold_at', today())->sum('total');
        $todayCount = Sale::whereDate('sold_at', today())->count();
        $yesterday = Sale::whereDate('sold_at', today()->subDay())->sum('total');
        $todayChange = $yesterday > 0 ? (($today - $yesterday) / $yesterday) * 100 : 0;

        $periodLabel = $this->getPeriodLabel($filters);

        return [
            Stat::make($periodLabel . ' Sales', '₱' . number_format($currentPeriod, 2))
                ->description($change >= 0 ? '+' . number_format($change, 1) . '% from previous period' : number_format($change, 1) . '% from previous period')
                ->descriptionIcon($change >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($change >= 0 ? 'success' : 'danger')
                ->chart([7, 4, 6, 8, 5, 9, $currentPeriod / 1000]),

            Stat::make('Today\'s Sales', '₱' . number_format($today, 2))
                ->description($todayChange >= 0 ? '+' . number_format($todayChange, 1) . '% from yesterday' : number_format($todayChange, 1) . '% from yesterday')
                ->descriptionIcon($todayChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($todayChange >= 0 ? 'success' : 'danger'),

            Stat::make($periodLabel . ' Transactions', $currentCount)
                ->description('Total sales count in period')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('warning'),

            Stat::make('Today\'s Transactions', $todayCount)
                ->description('Total sales count today')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),
        ];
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
                'start' => \Carbon\Carbon::parse($filters['start_date'] ?? now()->startOfMonth()),
                'end' => \Carbon\Carbon::parse($filters['end_date'] ?? now()),
            ],
            default => [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth(),
            ],
        };
    }

    protected function getPreviousPeriod(?array $filters): array
    {
        $period = $filters['period'] ?? 'this_month';

        return match($period) {
            'today' => [
                'start' => now()->subDay()->startOfDay(),
                'end' => now()->subDay()->endOfDay(),
            ],
            'yesterday' => [
                'start' => now()->subDays(2)->startOfDay(),
                'end' => now()->subDays(2)->endOfDay(),
            ],
            'this_week' => [
                'start' => now()->subWeek()->startOfWeek(),
                'end' => now()->subWeek()->endOfWeek(),
            ],
            'last_week' => [
                'start' => now()->subWeeks(2)->startOfWeek(),
                'end' => now()->subWeeks(2)->endOfWeek(),
            ],
            'this_month' => [
                'start' => now()->subMonth()->startOfMonth(),
                'end' => now()->subMonth()->endOfMonth(),
            ],
            'last_month' => [
                'start' => now()->subMonths(2)->startOfMonth(),
                'end' => now()->subMonths(2)->endOfMonth(),
            ],
            'this_year' => [
                'start' => now()->subYear()->startOfYear(),
                'end' => now()->subYear()->endOfYear(),
            ],
            'custom' => [
                'start' => \Carbon\Carbon::parse($filters['start_date'] ?? now()->startOfMonth())->subDays(
                    \Carbon\Carbon::parse($filters['end_date'] ?? now())->diffInDays(\Carbon\Carbon::parse($filters['start_date'] ?? now()->startOfMonth())) + 1
                ),
                'end' => \Carbon\Carbon::parse($filters['start_date'] ?? now()->startOfMonth())->subDay(),
            ],
            default => [
                'start' => now()->subMonth()->startOfMonth(),
                'end' => now()->subMonth()->endOfMonth(),
            ],
        };
    }

    protected function getPeriodLabel(?array $filters): string
    {
        $period = $filters['period'] ?? 'this_month';

        return match($period) {
            'today' => 'Today\'s',
            'yesterday' => 'Yesterday\'s',
            'this_week' => 'This Week\'s',
            'last_week' => 'Last Week\'s',
            'this_month' => 'This Month\'s',
            'last_month' => 'Last Month\'s',
            'this_year' => 'This Year\'s',
            'custom' => 'Period',
            default => 'This Month\'s',
        };
    }
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }

}
