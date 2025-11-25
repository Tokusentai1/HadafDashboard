<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use App\Models\Product;
use Filament\Tables;
use Filament\Forms;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $activeNavigationIcon = 'heroicon-s-tag';

    public static function getNavigationGroup(): ?string
    {
        return __('productFields.products');
    }

    public static function getNavigationLabel(): string
    {
        return __('productFields.products');
    }

    public static function getPluralLabel(): string
    {
        return __('productFields.products');
    }

    public static function getModelLabel(): string
    {
        return __('productFields.product');
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('productFields.product'))
                    ->description(__('productFields.description'))
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label(__('productFields.code'))
                            ->numeric()
                            ->required()
                            ->minLength(7)
                            ->maxLength(7)
                            ->unique('products', 'code', ignoreRecord: true)
                            ->prefixIcon('heroicon-o-cog')
                            ->prefixIconColor('primary')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('name')
                            ->label(__('productFields.name'))
                            ->string()
                            ->required()
                            ->minLength(5)
                            ->maxLength(255)
                            ->prefixIcon('heroicon-o-tag')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('quantity')
                            ->label(__('productFields.quantity'))
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minLength(1)
                            ->maxLength(6)
                            ->prefixIcon('heroicon-o-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\Select::make('unit')
                            ->label(__('productFields.unit'))
                            ->prefixIcon('heroicon-o-calculator')
                            ->prefixIconColor('primary')
                            ->options([
                                'M' => 'M',
                                'KIT' => 'KIT',
                                'EA' => 'EA',
                            ]),
                        Forms\Components\TextInput::make('unit_value')
                            ->label(__('productFields.unitValue'))
                            ->numeric()
                            ->minLength(1)
                            ->maxLength(6)
                            ->prefixIcon('heroicon-o-calculator')
                            ->prefixIconColor('primary'),
                        Forms\Components\Select::make('column')
                            ->label(__('productFields.column'))
                            ->options(array_combine(range('A', 'Z'), range('A', 'Z')))
                            ->nullable()
                            ->live()
                            ->prefixIcon('heroicon-o-inbox')
                            ->prefixIconColor('primary'),
                        Forms\Components\Select::make('row')
                            ->label(__('productFields.row'))
                            ->options(function (callable $get) {
                                $column = $get('column');
                                if ($column) {
                                    $options = array_map(fn($num) => $column . $num, range(1, 4));
                                    return array_combine($options, $options);
                                }
                                return [];
                            })
                            ->reactive()
                            ->nullable()
                            ->hidden(fn($get) => $get('column') === null)
                            ->prefixIcon('heroicon-o-inbox-stack')
                            ->prefixIconColor('primary'),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label(__('productFields.code'))
                    ->icon('heroicon-s-cog')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('name')
                    ->icon('heroicon-s-tag')
                    ->iconColor('primary')
                    ->label(__('productFields.name'))
                    ->searchable(isIndividual: true, isGlobal: false)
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
                    ->sortable()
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
            ])
            ->filters([])
            ->headerActions([])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make()->visible(function ($record) {
                        return empty(array_intersect(['admin'], $record->roles ?? []));
                    }),
                    Tables\Actions\DeleteAction::make()->visible(function ($record) {
                        return empty(array_intersect(['admin'], $record->roles ?? []));
                    }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
