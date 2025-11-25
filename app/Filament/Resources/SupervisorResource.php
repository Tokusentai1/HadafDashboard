<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupervisorResource\Pages;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use App\Models\Supervisor;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Forms;

class SupervisorResource extends Resource
{
    protected static ?string $model = Supervisor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $activeNavigationIcon = 'heroicon-s-user-group';

    public static function getNavigationGroup(): ?string
    {
        return __('orderFields.orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('supervisorFields.supervisors');
    }

    public static function getPluralLabel(): string
    {
        return __('supervisorFields.supervisors');
    }

    public static function getModelLabel(): string
    {
        return __('supervisorFields.supervisor');
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('supervisorFields.supervisor'))
                    ->description(__('supervisorFields.description'))
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('supervisorFields.name'))
                            ->required()
                            ->string()
                            ->minLength(3)
                            ->maxLength(50)
                            ->prefixIcon('heroicon-o-user')
                            ->prefixIconColor('primary'),
                        Forms\Components\TextInput::make('phone')
                            ->label(__('supervisorFields.phone'))
                            ->numeric()
                            ->required()
                            ->minLength(10)
                            ->maxLength(15)
                            ->prefixIcon('heroicon-o-phone')
                            ->prefixIconColor('primary')
                            ->unique('supervisors', 'phone', ignoreRecord: true),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('supervisorFields.name'))
                    ->icon('heroicon-s-user')
                    ->iconColor('primary')
                    ->toggleable()
                    ->searchable(isIndividual: true, isGlobal: false),
                Tables\Columns\TextColumn::make('phone')
                    ->label(__('supervisorFields.phone'))
                    ->icon('heroicon-s-phone')
                    ->iconColor('primary')
                    ->toggleable(),
            ])
            ->filters([])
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
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSupervisors::route('/'),
            'create' => Pages\CreateSupervisor::route('/create'),
            'edit' => Pages\EditSupervisor::route('/{record}/edit'),
        ];
    }
}
