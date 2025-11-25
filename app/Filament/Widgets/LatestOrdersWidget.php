<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource\Pages;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Filament\Resources\OrderResource;
use Filament\Tables\Table;
use Filament\Tables;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function boot(): void
    {
        static::$heading = __('orderFields.latestOrders');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                OrderResource::getEloquentQuery()
                    ->where('isFinished', false)
            )
            ->defaultPaginationPageOption(5)
            ->defaultSort('orderDate', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('schemeNumber')
                    ->label(__('orderFields.schemeNumber'))
                    ->icon('heroicon-s-document-text')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('notification_number')
                    ->label(__('orderFields.notificationNumber'))
                    ->icon('heroicon-s-document-text')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('material_reservation_number')
                    ->label(__('orderFields.materialReservationNumber'))
                    ->icon('heroicon-s-document-text')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('region')
                    ->label(__('orderFields.region'))
                    ->icon('heroicon-s-globe-alt')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('orderDate')
                    ->label(__('orderFields.orderDate'))
                    ->icon('heroicon-o-calendar')
                    ->iconColor('primary')
                    ->toggleable()
                    ->date('Y-m-d'),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label(__('supplierFields.supplier'))
                    ->icon('heroicon-s-truck')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('supervisor.name')
                    ->label(__('supervisorFields.supervisor'))
                    ->icon('heroicon-s-user-group')
                    ->iconColor('primary')
                    ->toggleable(),
            ])
            ->recordUrl(
                fn($record): string => Pages\ViewOrder::getUrl([$record->id]),
            );
    }
}
