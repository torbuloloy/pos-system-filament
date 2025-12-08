<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected ?string $heading = 'Sales Overview (Last 7 Days)';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 2;


    protected function getData(): array
    {
        $data = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labels[] = $date->format('M d');
            $data[] = Sale::whereDate('sold_at', $date)->sum('total');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Daily Sales (₱)',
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
        $total = array_sum($this->getCachedData()['datasets'][0]['data']);
        return 'Total 7-day sales: ₱' . number_format($total, 2);
    }
}
