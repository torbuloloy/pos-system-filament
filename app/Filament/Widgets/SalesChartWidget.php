<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;

    // 1. Define the available filters
    protected function getFilters(): ?array
    {
        return [
            'today' => 'Today',
            'week' => 'Last 7 Days',
            'month' => 'Last 30 Days',
            'year' => 'This Year',
        ];
    }

    public ?string $filter = 'week';

    public function getHeading(): string
    {
        return match ($this->filter) {
            'today' => 'Sales Overview (Today)',
            'week' => 'Sales Overview (Last 7 Days)',
            'month' => 'Sales Overview (Last 30 Days)',
            'year' => 'Sales Overview (This Year)',
            default => 'Sales Overview',
        };
    }

    protected function getData(): array
    {
        $activeFilter = $this->filter;
        $data = [];
        $labels = [];

        // 4. Logic to handle different time ranges
        if ($activeFilter === 'today') {
            // Show hourly data for today
            for ($i = 0; $i < 24; $i++) {
                $start = Carbon::today()->addHours($i);
                $end = Carbon::today()->addHours($i + 1);

                $labels[] = $start->format('h A'); // e.g., 10 AM
                $data[] = Sale::whereBetween('sold_at', [$start, $end])->sum('total');
            }
        }
        elseif ($activeFilter === 'year') {
            // Show monthly data for the current year
            $now = Carbon::now();
            for ($i = 1; $i <= 12; $i++) {
                $month = Carbon::create($now->year, $i, 1);

                $labels[] = $month->format('M'); // e.g., Jan, Feb
                // Only query if the month has passed or is current
                if ($month->lte($now)) {
                    $data[] = Sale::whereYear('sold_at', $now->year)
                        ->whereMonth('sold_at', $i)
                        ->sum('total');
                } else {
                    $data[] = 0; // Future months
                }
            }
        }
        else {
            // Default logic for 'week' (7 days) and 'month' (30 days)
            $days = ($activeFilter === 'month') ? 29 : 6; // 0-based index

            for ($i = $days; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $labels[] = $date->format('M d');
                $data[] = Sale::whereDate('sold_at', $date)->sum('total');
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
        // Calculate total from the current dataset
        $data = $this->getCachedData();
        // Null check in case data hasn't loaded yet
        if (empty($data['datasets'][0]['data'])) {
            return null;
        }

        $total = array_sum($data['datasets'][0]['data']);
        return 'Total period sales: ₱' . number_format($total, 2);
    }
}
