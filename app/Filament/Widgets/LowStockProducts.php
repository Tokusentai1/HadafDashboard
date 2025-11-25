<?php

namespace App\Filament\Widgets;

use Filament\Widgets\TableWidget as BaseWidget;
use App\Filament\Resources\ProductResource;
use Filament\Tables\Table;
use Filament\Tables;

class LowStockProducts extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public static function boot(): void
    {
        static::$heading = __('productFields.lowStockProducts');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ProductResource::getEloquentQuery()
                    ->where(function ($query) {
                        $query->where('quantity', '<=', 5)
                            ->whereNull('unit_value');
                    })
                    ->orWhere(function ($query) {
                        $query->where('unit_value', '<=', 5)
                            ->whereNotNull('unit_value');
                    })
            )
            ->defaultPaginationPageOption(5)
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label(__('productFields.code'))
                    ->icon('heroicon-s-cog')
                    ->iconColor('primary')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('productFields.name'))
                    ->icon('heroicon-s-tag')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label(__('productFields.quantity'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('unit_value')
                    ->label(__('productFields.unit'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->toggleable()
                    ->prefix(fn($record) => $record->unit . ' '),
                Tables\Columns\TextColumn::make('column')
                    ->label(__('productFields.column'))
                    ->icon('heroicon-s-inbox')
                    ->iconColor('primary')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('row')
                    ->label(__('productFields.row'))
                    ->icon('heroicon-s-inbox-stack')
                    ->iconColor('primary')
                    ->sortable()
                    ->toggleable(),
            ]);
    }
}
