<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Dashboard';

    public function getColumns(): int | array
    {
        return [
            'default' => 1,
            'sm' => 2,
            'md' => 4,
            'lg' => 4,
            'xl' => 4,
        ];
    }

    public function filtersForm($form)
    {
        return $form
            ->schema([
                Select::make('period')
                    ->label('Period')
                    ->options([
                        'today' => 'Today',
                        'yesterday' => 'Yesterday',
                        'this_week' => 'This Week',
                        'last_week' => 'Last Week',
                        'this_month' => 'This Month',
                        'last_month' => 'Last Month',
                        'this_year' => 'This Year',
                        'custom' => 'Custom Range',
                    ])
                    ->default('this_month')
                    ->live(),

                DatePicker::make('start_date')
                    ->label('Start Date')
                    ->visible(fn ($get) => $get('period') === 'custom')
                    ->maxDate(fn ($get) => $get('end_date') ?: now()),

                DatePicker::make('end_date')
                    ->label('End Date')
                    ->visible(fn ($get) => $get('period') === 'custom')
                    ->minDate(fn ($get) => $get('start_date'))
                    ->maxDate(now()),
            ])
            ->columns(3);
    }

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\SalesOverviewWidget::class,
            \App\Filament\Widgets\SalesChartWidget::class,
            \App\Filament\Widgets\QuickStatsWidget::class,
            \App\Filament\Widgets\LowStockProductsWidget::class,
            \App\Filament\Widgets\TopSellingProductsWidget::class,
            \App\Filament\Widgets\RecentSalesWidget::class,
        ];
    }
    public static function canViewAny(): bool
    {
        return auth()->user()?->can('view_dashboard') ?? false;
    }
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('view_users') ?? false;
    }
}
