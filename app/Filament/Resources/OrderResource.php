<?php

namespace App\Filament\Resources;

use Hugomyb\FilamentMediaAction\Infolists\Components\Actions\MediaAction;
use DiscoveryDesign\FilamentGaze\Forms\Components\GazeBanner;
use Filament\Infolists\Components\RepeatableEntry;
use App\Filament\Resources\OrderResource\Pages;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Fieldset;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\Tabs;
use Filament\Forms\Components\Section;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Filters\Filter;
use Filament\Resources\Resource;
use Filament\Infolists\Infolist;
use App\Exports\OrderExport;
use Filament\Tables\Table;
use Filament\Forms\Form;
use App\Models\Order;
use Filament\Tables;
use Filament\Forms;


class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $activeNavigationIcon = 'heroicon-s-clipboard-document-list';

    public static function getNavigationGroup(): ?string
    {
        return __('orderFields.orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('orderFields.orders');
    }

    public static function getPluralLabel(): string
    {
        return __('orderFields.orders');
    }

    public static function getModelLabel(): string
    {
        return __('orderFields.order');
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                GazeBanner::make()
                    ->hideOnCreate()
                    ->lock()
                    ->canTakeControl(function () {
                        $user = Auth::user();
                        return in_array('admin', $user->roles ?? []);
                    })
                    ->pollTimer(15)
                    ->columnSpanFull(),
                Forms\Components\Tabs::make('order')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make(__('orderFields.order'))
                            ->icon('heroicon-s-document-text')
                            ->schema([
                                Section::make(__('orderFields.order'))
                                    ->description(__('orderFields.description'))
                                    ->schema([
                                        Forms\Components\TextInput::make('schemeNumber')
                                            ->label(__('orderFields.schemeNumber'))
                                            ->numeric()
                                            ->required()
                                            ->minLength(9)
                                            ->maxLength(11)
                                            ->unique('orders', 'schemeNumber', ignoreRecord: true)
                                            ->prefixIcon('heroicon-o-document-text')
                                            ->prefixIconColor('primary')
                                            ->disabled(fn() => ! in_array('admin', Auth::user()->roles ?? [])),
                                        Forms\Components\TextInput::make('notification_number')
                                            ->label(__('orderFields.notificationNumber'))
                                            ->prefixIcon('heroicon-o-document-text')
                                            ->prefixIconColor('primary')
                                            ->minLength(7)
                                            ->maxLength(9)
                                            ->disabled(fn() => ! in_array('admin', Auth::user()->roles ?? [])),
                                        Forms\Components\TextInput::make('material_reservation_number')
                                            ->label(__('orderFields.materialReservationNumber'))
                                            ->prefixIcon('heroicon-o-document-text')
                                            ->prefixIconColor('primary')
                                            ->minLength(7)
                                            ->maxLength(9)
                                            ->disabled(fn() => ! in_array('admin', Auth::user()->roles ?? [])),
                                        Forms\Components\DatePicker::make('orderDate')
                                            ->label(__('orderFields.orderDate'))
                                            ->native(false)
                                            ->firstDayOfWeek(7)
                                            ->closeOnDateSelection()
                                            ->prefixIcon('heroicon-o-calendar')
                                            ->prefixIconColor('primary')
                                            ->default(now())
                                            ->required(),
                                        Forms\Components\DatePicker::make('finishedDate')
                                            ->label(__('orderFields.finishedDate'))
                                            ->native(false)
                                            ->firstDayOfWeek(7)
                                            ->closeOnDateSelection()
                                            ->prefixIcon('heroicon-s-calendar')
                                            ->prefixIconColor('primary')
                                            ->nullable()
                                            ->requiredIf('IsFinished', true),
                                        Forms\Components\Select::make('supplier_id')
                                            ->label(__('supplierFields.supplier'))
                                            ->relationship('supplier', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->prefixIcon('heroicon-o-truck')
                                            ->prefixIconColor('primary')
                                            ->required(),
                                        Forms\Components\Select::make('supervisor_id')
                                            ->label(__('supervisorFields.supervisor'))
                                            ->relationship('supervisor', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->prefixIcon('heroicon-o-user-group')
                                            ->prefixIconColor('primary')
                                            ->required()
                                            ->columnSpan(2),
                                        Forms\Components\Select::make('region')
                                            ->label(__('orderFields.region'))
                                            ->prefixIcon('heroicon-o-globe-alt')
                                            ->prefixIconColor('primary')
                                            ->options([
                                                'north' => __('orderFields.north'),
                                                'south' => __('orderFields.south'),
                                                'east' => __('orderFields.east'),
                                                'west' => __('orderFields.west'),
                                            ])
                                            ->required()
                                            ->columnSpanFull(),
                                        Forms\Components\Toggle::make('isFinished')
                                            ->label(__('orderFields.isFinished'))
                                            ->required()
                                            ->default(false)
                                            ->onIcon('heroicon-o-check')
                                            ->onColor('primary')
                                            ->offIcon('heroicon-o-x-mark')
                                            ->offColor('danger')
                                            ->columnSpanFull(),
                                    ])->columns(2)
                            ]),
                        Forms\Components\Tabs\Tab::make(__('orderFields.notes'))
                            ->icon('heroicon-s-document-text')
                            ->schema([
                                Textarea::make('notes')
                                    ->label(__('orderFields.notes'))
                                    ->placeholder(__('orderFields.noteDescription'))
                                    ->rows(6)
                                    ->maxLength(65535)
                                    ->columnSpanFull(),
                            ])
                    ])->columnSpanFull()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('schemeNumber')
                    ->label(__('orderFields.schemeNumber'))
                    ->icon('heroicon-s-document-text')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('supplier.name')
                    ->label(__('supplierFields.supplier'))
                    ->icon('heroicon-s-truck')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('supervisor.name')
                    ->label(__('supervisorFields.supervisor'))
                    ->icon('heroicon-s-user-group')
                    ->iconColor('primary')
                    ->searchable(isIndividual: true, isGlobal: false)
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
                Tables\Columns\IconColumn::make('isFinished')
                    ->label(__('orderFields.isFinished'))
                    ->boolean()
                    ->trueIcon('heroicon-s-check')
                    ->falseIcon('heroicon-s-x-mark')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('orderDate')
                    ->label(__('orderFields.orderDate'))
                    ->icon('heroicon-o-calendar')
                    ->iconColor('primary')
                    ->toggleable()
                    ->date('Y-m-d'),
                Tables\Columns\TextColumn::make('finishedDate')
                    ->label(__('orderFields.finishedDate'))
                    ->icon('heroicon-s-calendar')
                    ->iconColor('primary')
                    ->toggleable()
                    ->date('Y-m-d'),
            ])
            ->filters([
                Filter::make('isFinished')
                    ->label(__('orderFields.notFinished'))
                    ->query(
                        function ($query) {
                            return $query->where('isFinished', false);
                        }
                    ),
                SelectFilter::make('region')
                    ->label(__('orderFields.region'))
                    ->options([
                        'north' => __('orderFields.north'),
                        'south' => __('orderFields.south'),
                        'east' => __('orderFields.east'),
                        'west' => __('orderFields.west'),
                    ])
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make()->visible(function ($record) {
                        return empty(array_intersect(['admin'], $record->roles ?? []));
                    }),
                    Tables\Actions\Action::make('export')
                        ->label(__('orderFields.exportOrder'))
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function ($record) {
                            $order = $record->load([
                                'supplier',
                                'supervisor',
                                'products',
                            ]);
                            return Excel::download(
                                new OrderExport($order),
                                'order_' . $order->schemeNumber . '.xlsx'
                            );
                        }),
                ])
            ])
            ->headerActions([])
            ->bulkActions([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Tabs::make('Order')
                    ->tabs([
                        Tabs\Tab::make(__('orderFields.order'))
                            ->icon('heroicon-s-document-text')
                            ->schema([
                                Fieldset::make(__('orderFields.order'))
                                    ->schema([
                                        TextEntry::make('schemeNumber')
                                            ->label(__('orderFields.schemeNumber'))
                                            ->icon('heroicon-s-document-text')
                                            ->iconColor('primary'),
                                        TextEntry::make('notification_number')
                                            ->label(__('orderFields.notificationNumber'))
                                            ->icon('heroicon-s-document-text')
                                            ->iconColor('primary'),
                                        TextEntry::make('material_reservation_number')
                                            ->label(__('orderFields.materialReservationNumber'))
                                            ->icon('heroicon-s-document-text')
                                            ->iconColor('primary'),
                                        TextEntry::make('region')
                                            ->label(__('orderFields.region'))
                                            ->icon('heroicon-s-globe-alt')
                                            ->iconColor('primary'),
                                        IconEntry::make('isFinished')
                                            ->label(__('orderFields.isFinished'))
                                            ->boolean()
                                            ->trueIcon('heroicon-s-check')
                                            ->falseIcon('heroicon-s-x-mark'),
                                        TextEntry::make('orderDate')
                                            ->label(__('orderFields.orderDate'))
                                            ->icon('heroicon-o-calendar')
                                            ->iconColor('primary')
                                            ->date('Y-m-d'),
                                        TextEntry::make('finishedDate')
                                            ->label(__('orderFields.finishedDate'))
                                            ->icon('heroicon-s-calendar')
                                            ->iconColor('primary')
                                            ->date('Y-m-d'),
                                    ]),
                            ]),
                        Tabs\Tab::make(__('orderFields.notes'))
                            ->icon('heroicon-s-document-text')
                            ->schema([
                                Fieldset::make(__('orderFields.notes'))
                                    ->schema([
                                        TextEntry::make('notes')
                                            ->label('')
                                            ->markdown(false),
                                    ])
                            ])->hidden(fn($record) => blank($record->notes)),
                        Tabs\Tab::make(__('supplierFields.supplier'))
                            ->icon('heroicon-s-truck')
                            ->schema([
                                Fieldset::make(__('supplierFields.supplier'))
                                    ->schema([
                                        TextEntry::make('supplier.name')
                                            ->label(__('supplierFields.supplier'))
                                            ->icon('heroicon-s-truck')
                                            ->iconColor('primary')
                                            ->hintAction(
                                                MediaAction::make(__('supplierFields.license'))
                                                    ->icon('heroicon-s-document-text')
                                                    ->media(fn($record) => '/storage/license/' . $record->supplier->license),
                                            ),
                                        TextEntry::make('supplier.phone')
                                            ->label(__('supplierFields.phone'))
                                            ->icon('heroicon-s-phone')
                                            ->iconColor('primary'),
                                    ]),
                            ]),
                        Tabs\Tab::make(__('supervisorFields.supervisor'))
                            ->icon('heroicon-s-user-group')
                            ->schema([
                                Fieldset::make(__('supervisorFields.supervisor'))
                                    ->schema([
                                        TextEntry::make('supervisor.name')
                                            ->label(__('supervisorFields.supervisor'))
                                            ->icon('heroicon-s-user-group')
                                            ->iconColor('primary'),
                                        TextEntry::make('supervisor.phone')
                                            ->label(__('supervisorFields.phone'))
                                            ->icon('heroicon-s-phone')
                                            ->iconColor('primary'),
                                    ]),
                            ]),
                        Tabs\Tab::make(__('productFields.products'))
                            ->icon('heroicon-s-tag')
                            ->schema([
                                RepeatableEntry::make('products')
                                    ->label('')
                                    ->schema([
                                        TextEntry::make('code')
                                            ->label(__('productFields.code'))
                                            ->bulleted(),
                                        TextEntry::make('name')
                                            ->label(__('productFields.name'))
                                            ->bulleted(),
                                        TextEntry::make('pivot.quantityOrdered')
                                            ->label(__('orderFields.quantityOrdered'))
                                            ->bulleted(),
                                        TextEntry::make('pivot.quantityBrought')
                                            ->label(__('orderFields.quantityBrought'))
                                            ->bulleted(),
                                        TextEntry::make('pivot.quantityReturned')
                                            ->label(__('orderFields.quantityReturned'))
                                            ->bulleted(),
                                        TextEntry::make('pivot.difference')
                                            ->label(__('orderFields.difference'))
                                            ->bulleted(),
                                    ])
                                    ->grid(5)
                                    ->contained(false)
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpan(2)
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
