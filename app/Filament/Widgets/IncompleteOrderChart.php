<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Order;

class IncompleteOrderChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected static ?string $maxHeight = '400px';

    public function getHeading(): ?string
    {
        return __('orderFields.incompleteByRegion');
    }

    protected function getData(): array
    {
        $data = Order::groupBy('region')
            ->selectRaw('region, COUNT(*) as count')
            ->where('isFinished', false)
            ->pluck('count', 'region');
        return [
            'labels' => $data->keys()->map(fn($key) => __('orderFields.' . $key)),
            'datasets' => [
                [
                    'data' => $data->values(),
                    'label' => 'orders uncompleted via region',
                    'backgroundColor' => [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 206, 86)',
                        'rgb(75, 192, 192)',
                    ],
                ]
            ]
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
