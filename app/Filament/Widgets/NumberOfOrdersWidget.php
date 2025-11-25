<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Enums\IconPosition;
use App\Models\Product;
use App\Models\Order;

class NumberOfOrdersWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('widget.finishedOrders'), Order::where('isFinished', true)->count())
                ->description(__('widget.finishedOrdersDescription'))
                ->descriptionIcon('heroicon-s-arrow-trending-up', IconPosition::After)
                ->chart([2, 5, 2, 7, 4, 2, 10])
                ->color('success'),
            Stat::make(__('widget.unfinishedOrders'), Order::where('isFinished', false)->count())
                ->description(__('widget.unfinishedOrdersDescription'))
                ->descriptionIcon('heroicon-s-arrow-trending-down', IconPosition::After)
                ->chart([6, 5, 2, 3, 4, 2, 1])
                ->color('warning'),
            Stat::make(__('productFields.lowStockProducts'), Product::where('quantity', '<=', 5)->count())
                ->description(__('widget.productDescription'))
                ->descriptionIcon('heroicon-s-calculator', IconPosition::After)
                ->chart([2, 5, 2, 7, 4, 2, 6])
                ->color('warning'),
            Stat::make(__('widget.10daysOrders'), Order::where('created_at', '>=', now()->subDays(10))->count())
                ->description(__('widget.10daysOrdersDescription'))
                ->descriptionIcon('heroicon-s-shopping-bag', IconPosition::After)
                ->chart([2, 5, 2, 7, 4, 2, 10])
                ->color('danger'),
        ];
    }
}
