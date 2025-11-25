<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Form;
use Filament\Tables;
use App\Models\User;
use Filament\Forms;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $activeNavigationIcon = 'heroicon-s-user';

    public static function getNavigationGroup(): ?string
    {
        return __('userFields.users');
    }

    public static function getNavigationLabel(): string
    {
        return __('userFields.users');
    }

    public static function getPluralLabel(): string
    {
        return __('userFields.users');
    }

    public static function getModelLabel(): string
    {
        return __('userFields.user');
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Create or Update User')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('userFields.user'))
                            ->icon('heroicon-s-user')
                            ->schema([
                                Section::make(__('userFields.user'))
                                    ->description(__('userFields.description'))
                                    ->icon('heroicon-o-user')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label(__('userFields.name'))
                                            ->prefixIcon('heroicon-o-user')
                                            ->prefixIconColor('primary')
                                            ->required()
                                            ->string()
                                            ->minLength(3)
                                            ->maxLength(30),
                                        Forms\Components\TextInput::make('email')
                                            ->label(__('userFields.email'))
                                            ->prefixIcon('heroicon-o-envelope')
                                            ->prefixIconColor('primary')
                                            ->email()
                                            ->required()
                                            ->maxLength(100)
                                            ->unique('users', 'email', ignoreRecord: true),
                                        Forms\Components\TextInput::make('password')
                                            ->label(__('userFields.password'))
                                            ->prefixIcon('heroicon-o-key')
                                            ->prefixIconColor('primary')
                                            ->password()
                                            ->required(fn(string $context): bool => $context === 'create')
                                            ->minLength(8)
                                            ->maxLength(30)
                                            ->dehydrated(fn($state) => filled($state))
                                            ->columnSpanFull(),
                                    ])->columns(2)
                            ]),
                        Forms\Components\Tabs\Tab::make(__('userFields.roles'))
                            ->icon(
                                'heroicon-s-lock-closed'
                            )
                            ->schema([
                                Section::make(__('userFields.roles'))
                                    ->description(__('userFields.rolesDescription'))
                                    ->icon('heroicon-o-lock-closed')
                                    ->schema([
                                        Forms\Components\CheckboxList::make('roles')
                                            ->label(__('userFields.roles'))
                                            ->required()
                                            ->options([
                                                'admin' => __('userFields.admin'),
                                                'contractor' => __('userFields.contractor'),
                                            ])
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
                    ->label(__('userFields.name'))
                    ->icon('heroicon-s-user')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('email')
                    ->label(__('userFields.email'))
                    ->icon('heroicon-s-envelope')
                    ->iconColor('primary')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('roles')
                    ->label(__('userFields.roles'))
                    ->icon(
                        'heroicon-s-lock-closed'
                    )
                    ->iconColor('primary')
                    ->toggleable(),
            ])
            ->filters([])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->visible(function ($record) {
                            return empty(array_intersect(['admin'], $record->roles ?? []));
                        }),
                    Tables\Actions\DeleteAction::make()
                        ->visible(function ($record) {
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
