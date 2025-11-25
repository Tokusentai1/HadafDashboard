<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\AttachAction;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\Section;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Forms;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('productFields.products');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('productFields.products'))
                    ->description(__('productFields.description'))
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label(__('productFields.code'))
                            ->prefixIcon('heroicon-o-cog')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('name')
                            ->label(__('productFields.name'))
                            ->prefixIcon('heroicon-o-tag')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantityOrdered')
                            ->label(__('orderFields.quantityOrdered'))
                            ->prefixIcon('heroicon-o-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantityBrought')
                            ->label(__('orderFields.quantityBrought'))
                            ->numeric()
                            ->default(0)
                            ->minLength(1)
                            ->maxLength(5)
                            ->prefixIcon('heroicon-s-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantityReturned')
                            ->label(__('orderFields.quantityReturned'))
                            ->numeric()
                            ->default(0)
                            ->minLength(1)
                            ->maxLength(5)
                            ->prefixIcon('heroicon-s-calculator')
                            ->prefixIconColor('primary'),
                    ])
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('productFields.products'))
            ->recordTitleAttribute('code')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label(__('productFields.code'))
                    ->icon('heroicon-s-cog')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('productFields.name'))
                    ->icon('heroicon-s-tag')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('quantityOrdered')
                    ->label(__('orderFields.quantityOrdered'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('quantityBrought')
                    ->label(__('orderFields.quantityBrought'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('quantityReturned')
                    ->label(__('orderFields.quantityReturned'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('difference')
                    ->label(__('orderFields.difference'))
                    ->icon('heroicon-s-calculator')
                    ->iconColor('primary')
                    ->toggleable(),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\AttachAction::make()
                    ->preloadRecordSelect()
                    ->modalHeading(__('orderFields.attachProduct'))
                    ->form(fn(AttachAction $action): array => [
                        $action->getRecordSelect(),
                        Forms\Components\TextInput::make('quantityOrdered')
                            ->label(__('orderFields.quantityOrdered'))
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minLength(1)
                            ->maxLength(5)
                            ->prefixIcon('heroicon-o-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantityBrought')
                            ->label(__('orderFields.quantityBrought'))
                            ->numeric()
                            ->nullable()
                            ->default(0)
                            ->minLength(1)
                            ->maxLength(5)
                            ->prefixIcon('heroicon-s-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantityReturned')
                            ->label(__('orderFields.quantityReturned'))
                            ->numeric()
                            ->nullable()
                            ->default(0)
                            ->minLength(1)
                            ->maxLength(5)
                            ->prefixIcon('heroicon-s-calculator')
                            ->prefixIconColor('primary'),
                    ])
            ])
            ->actions([
                Tables\Actions\EditAction::make()
            ])
            ->bulkActions([]);
    }
}
