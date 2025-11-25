<?php

namespace App\Filament\Resources;

use Hugomyb\FilamentMediaAction\Tables\Actions\MediaAction;
use App\Filament\Resources\SupplierResource\Pages;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use App\Models\Supplier;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Forms;

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $activeNavigationIcon = 'heroicon-s-truck';

    public static function getNavigationGroup(): ?string
    {
        return __('orderFields.orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('supplierFields.suppliers');
    }

    public static function getPluralLabel(): string
    {
        return __('supplierFields.suppliers');
    }

    public static function getModelLabel(): string
    {
        return __('supplierFields.supplier');
    }

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Create or Update Supplier')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('supplierFields.supplier'))
                            ->icon('heroicon-s-user')
                            ->schema([
                                Section::make(__('supplierFields.supplier'))
                                    ->description(__('supplierFields.description'))
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label(__('supplierFields.name'))
                                            ->prefixIcon('heroicon-o-user')
                                            ->prefixIconColor('primary')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(50),
                                        Forms\Components\TextInput::make('phone')
                                            ->label(__('supplierFields.phone'))
                                            ->prefixIcon('heroicon-o-phone')
                                            ->prefixIconColor('primary')
                                            ->numeric()
                                            ->required()
                                            ->minLength(10)
                                            ->maxLength(15)
                                            ->unique('suppliers', 'phone', ignoreRecord: true),
                                    ])->columns(2)
                            ]),
                        Forms\Components\Tabs\Tab::make(__('supplierFields.license'))
                            ->icon(
                                'heroicon-s-document'
                            )
                            ->schema([
                                Section::make(__('supplierFields.license'))
                                    ->description(__('supplierFields.licenseDescription'))
                                    ->schema([
                                        Forms\Components\FileUpload::make('license')
                                            ->label(__('supplierFields.license'))
                                            ->disk('license')
                                            ->required(fn(string $context) => $context === 'create')
                                    ]),
                            ])
                    ]),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('supplierFields.name'))
                    ->icon('heroicon-s-user')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label(__('supplierFields.phone'))
                    ->icon('heroicon-s-phone')
                    ->iconColor('primary')
                    ->toggleable()
                    ->alignEnd(),
            ])
            ->filters([])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make()->visible(function ($record) {
                        return empty(array_intersect(['admin'], $record->roles ?? []));
                    }),
                    MediaAction::make(__('supplierFields.license'))
                        ->icon('heroicon-o-document-text')
                        ->media(fn($record) => '/storage/license/' . $record->license),
                    Tables\Actions\DeleteAction::make()->visible(function ($record) {
                        return empty(array_intersect(['admin'], $record->roles ?? []));
                    }),
                ])
            ])
            ->headerActions([])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
