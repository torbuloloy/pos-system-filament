<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Carbon\Carbon;

class SalesChartWidget extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;

    public function getHeading(): string
    {
        $filters = $this->filters;
        $period = $filters['period'] ?? 'today';

        return match ($period) {
            'today' => 'Sales Overview (Today)',
            'yesterday' => 'Sales Overview (Yesterday)',
            'this_week' => 'Sales Overview (This Week)',
            'last_week' => 'Sales Overview (Last Week)',
            'this_month' => 'Sales Overview (This Month)',
            'last_month' => 'Sales Overview (Last Month)',
            'this_year' => 'Sales Overview (This Year)',
            'custom' => 'Sales Overview (Custom Period)',
            default => 'Sales Overview',
        };
    }

    protected function getData(): array
    {
        $filters = $this->filters;
        $period = $filters['period'] ?? 'this_month';

        $data = [];
        $labels = [];

        // Handle different periods
        if ($period === 'today' || $period === 'yesterday') {
            // Show hourly data
            $date = $period === 'today' ? Carbon::today() : Carbon::yesterday();

            for ($i = 0; $i < 24; $i++) {
                $start = $date->copy()->addHours($i);
                $end = $date->copy()->addHours($i + 1);

                $labels[] = $start->format('h A');
                $data[] = Sale::whereBetween('sold_at', [$start, $end])->sum('total');
            }
        }
        elseif ($period === 'this_year') {
            // Show monthly data for the current year
            $now = Carbon::now();
            for ($i = 1; $i <= 12; $i++) {
                $month = Carbon::create($now->year, $i, 1);

                $labels[] = $month->format('M');
                if ($month->lte($now)) {
                    $data[] = Sale::whereYear('sold_at', $now->year)
                        ->whereMonth('sold_at', $i)
                        ->sum('total');
                } else {
                    $data[] = 0;
                }
            }
        }
        elseif ($period === 'this_week' || $period === 'last_week') {
            // Show daily data for the week
            $start = $period === 'this_week'
                ? Carbon::now()->startOfWeek()
                : Carbon::now()->subWeek()->startOfWeek();

            for ($i = 0; $i < 7; $i++) {
                $date = $start->copy()->addDays($i);
                $labels[] = $date->format('D, M d');
                $data[] = Sale::whereDate('sold_at', $date)->sum('total');
            }
        }
        elseif ($period === 'this_month' || $period === 'last_month') {
            // Show daily data for the month
            $start = $period === 'this_month'
                ? Carbon::now()->startOfMonth()
                : Carbon::now()->subMonth()->startOfMonth();
            $end = $period === 'this_month'
                ? Carbon::now()->endOfMonth()
                : Carbon::now()->subMonth()->endOfMonth();

            $currentDate = $start->copy();
            while ($currentDate->lte($end)) {
                $labels[] = $currentDate->format('M d');
                $data[] = Sale::whereDate('sold_at', $currentDate)->sum('total');
                $currentDate->addDay();
            }
        }
        elseif ($period === 'custom') {
            // Show data based on custom date range
            $startDate = Carbon::parse($filters['start_date'] ?? now()->startOfMonth());
            $endDate = Carbon::parse($filters['end_date'] ?? now());

            $daysDiff = $startDate->diffInDays($endDate);

            // If range is more than 60 days, group by week
            if ($daysDiff > 60) {
                $currentDate = $startDate->copy()->startOfWeek();
                while ($currentDate->lte($endDate)) {
                    $weekEnd = $currentDate->copy()->endOfWeek();
                    if ($weekEnd->gt($endDate)) {
                        $weekEnd = $endDate;
                    }

                    $labels[] = $currentDate->format('M d');
                    $data[] = Sale::whereBetween('sold_at', [$currentDate, $weekEnd])->sum('total');
                    $currentDate->addWeek();
                }
            } else {
                // Show daily data
                $currentDate = $startDate->copy();
                while ($currentDate->lte($endDate)) {
                    $labels[] = $currentDate->format('M d');
                    $data[] = Sale::whereDate('sold_at', $currentDate)->sum('total');
                    $currentDate->addDay();
                }
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales (₱)',
                    'data' => $data,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public function getDescription(): ?string
    {
        $data = $this->getCachedData();
        if (empty($data['datasets'][0]['data'])) {
            return null;
        }

        $total = array_sum($data['datasets'][0]['data']);
        return 'Total period sales: ₱' . number_format($total, 2);
    }
    public static function canView(): bool
    {
        return auth()->user()?->hasRole('admin');
    }

}
