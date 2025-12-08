<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $today = Sale::whereDate('sold_at', today())->sum('total');
        $yesterday = Sale::whereDate('sold_at', today()->subDay())->sum('total');
        $thisMonth = Sale::whereMonth('sold_at', now()->month)->sum('total');
        $lastMonth = Sale::whereMonth('sold_at', now()->subMonth()->month)->sum('total');

        $todayCount = Sale::whereDate('sold_at', today())->count();
        $yesterdayCount = Sale::whereDate('sold_at', today()->subDay())->count();

        $todayChange = $yesterday > 0 ? (($today - $yesterday) / $yesterday) * 100 : 0;
        $monthChange = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : 0;

        return [
            Stat::make('Today\'s Sales', '₱' . number_format($today, 2))
                ->description($todayChange >= 0 ? '+' . number_format($todayChange, 1) . '% from yesterday' : number_format($todayChange, 1) . '% from yesterday')
                ->descriptionIcon($todayChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($todayChange >= 0 ? 'success' : 'danger')
                ->chart([7, 4, 6, 8, 5, 9, $today / 1000]),

            Stat::make('Yesterday\'s Sales', '₱' . number_format($yesterday, 2))
                ->description($yesterdayCount . ' transactions')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('info'),

            Stat::make('This Month', '₱' . number_format($thisMonth, 2))
                ->description($monthChange >= 0 ? '+' . number_format($monthChange, 1) . '% from last month' : number_format($monthChange, 1) . '% from last month')
                ->descriptionIcon($monthChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($monthChange >= 0 ? 'success' : 'danger'),

            Stat::make('Today\'s Transactions', $todayCount)
                ->description('Total sales count today')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('warning'),
        ];
    }
}
