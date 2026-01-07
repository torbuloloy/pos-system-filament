<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Unit;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(['md' => 3, 'lg' => 3])
            ->components([

                // === LEFT COLUMN (Takes 2/3 of space) ===
                Group::make()
                    ->columnSpan(['md' => 2])
                    ->schema([
                        Section::make('Product Details')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Product Name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Pricing')
                            ->columns(2)
                            ->schema([
                                TextInput::make('cost_price')
                                    ->label('Cost Price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('₱')
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                        if ($state && !$get('selling_price')) {
                                            $set('selling_price', number_format($state * 1.3, 2, '.', ''));
                                        }
                                    }),

                                TextInput::make('selling_price')
                                    ->label('Selling Price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('₱')
                                    ->minValue(0)
                                    ->live(onBlur: true)
                                    ->helperText(function (Get $get) {
                                        $cost = $get('cost_price');
                                        $selling = $get('selling_price');

                                        if ($cost && $selling && $selling > $cost) {
                                            $markup = (($selling - $cost) / $cost) * 100;
                                            return 'Markup: ' . number_format($markup, 2) . '%';
                                        }

                                        return null;
                                    }),

                                Placeholder::make('profit_info')
                                    ->label('Profit & Tithe')
                                    ->content(function (Get $get) {
                                        $cost = (float) $get('cost_price');
                                        $selling = (float) $get('selling_price');

                                        if ($cost <= 0 || $selling <= 0 || $selling <= $cost) {
                                            return '—';
                                        }

                                        $profit = $selling - $cost;
                                        $tithe = $profit * 0.10;

                                        return sprintf(
                                            "Profit: ₱%s | Tithe (10%%): ₱%s",
                                            number_format($profit, 2),
                                            number_format($tithe, 2)
                                        );
                                    })
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Unit Configuration')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        Select::make('base_unit_id')
                                            ->label('Base Unit')
                                            ->relationship('baseUnit', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function ($state, callable $set) {
                                                // Reset dependent units when base changes
                                                $set('purchase_unit_id', $state);
                                                $set('selling_unit_id', $state);
                                            })
                                            ->createOptionForm([
                                                TextInput::make('name')
                                                    ->required()
                                                    ->maxLength(255),
                                                TextInput::make('abbreviation')
                                                    ->maxLength(20),
                                                TextInput::make('multiplier')
                                                    ->numeric()
                                                    ->default(1)
                                                    ->minValue(0.0001) // ✅ FIXED: Prevent zero/negative
                                                    ->step(0.0001)
                                                    ->required(),
                                                Select::make('type')
                                                    ->options([
                                                        'both' => 'Both',
                                                        'purchase' => 'Purchase',
                                                        'sell' => 'Sell',
                                                    ])
                                                    ->default('both')
                                                    ->required(),
                                            ]),

                                        Select::make('purchase_unit_id')
                                            ->label('Purchase Unit')
                                            ->options(fn(Get $get) => Unit::whereIn('type', ['both', 'purchase'])->pluck('name', 'id')) // ✅ FIXED: Use Get $get for reactivity
                                            ->searchable()
                                            ->preload() // ✅ FIXED: Added preload
                                            ->required()
                                            ->live(), // ✅ FIXED: Added live for reactive suffix

                                        Select::make('selling_unit_id')
                                            ->label('Selling Unit')
                                            ->options(fn(Get $get) => Unit::whereIn('type', ['both', 'sell'])->pluck('name', 'id')) // ✅ FIXED: Use Get $get for reactivity
                                            ->searchable()
                                            ->preload() // ✅ FIXED: Added preload
                                            ->required()
                                            ->live(), // ✅ FIXED: Added live for reactive suffix
                                    ]),

                                Repeater::make('additional_units')
                                    ->label('Additional Conversions')
                                    ->schema([
                                        Grid::make(4)
                                            ->schema([
                                                Select::make('unit_id')
                                                    ->label('Unit')
                                                    ->options(Unit::pluck('name', 'id'))
                                                    ->searchable()
                                                    ->required()
                                                    ->distinct()
                                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                                Select::make('type')
                                                    ->options([
                                                        'purchase' => 'Purchase',
                                                        'sell' => 'Sell'
                                                    ])
                                                    ->required(),

                                                TextInput::make('multiplier')
                                                    ->label('Multiplier')
                                                    ->numeric()
                                                    ->required()
                                                    ->default(1)
                                                    ->minValue(0.0001) // ✅ FIXED: Prevent zero/negative
                                                    ->step(0.0001)
                                                    ->suffix('x base'),

                                                TextInput::make('price')
                                                    ->label('Override Price')
                                                    ->numeric()
                                                    ->minValue(0) // ✅ FIXED: Added validation
                                                    ->prefix('₱'),
                                            ]),
                                    ])
                                    ->defaultItems(0)
                                    ->addActionLabel('Add Conversion')
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ]),
                    ]),

                // === RIGHT COLUMN (Takes 1/3 of space) ===
                Group::make()
                    ->columnSpan(['md' => 1])
                    ->schema([
                        Section::make('Organization')
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255),
                                    ]),

                                Select::make('brand_id')
                                    ->label('Brand')
                                    ->relationship('brand', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->required()
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Section::make('Inventory Codes')
                            ->schema([
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),

                                TextInput::make('barcode')
                                    ->label('Barcode')
                                    ->maxLength(255),
                            ]),

                        Section::make('Stock Control')
                            ->schema([
                                TextInput::make('stock')
                                    ->label('Current Stock')
                                    ->required()
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->step(0.0001)
                                    ->suffix(fn(Get $get) => self::getUnitLabel($get('base_unit_id'))),

                                TextInput::make('reorder_level')
                                    ->label('Reorder Point')
                                    ->required()
                                    ->numeric()
                                    ->default(5)
                                    ->minValue(0)
                                    ->step(0.0001)
                                    ->suffix(fn(Get $get) => self::getUnitLabel($get('base_unit_id'))),
                            ]),
                    ]),
            ]);
    }

    /**
     * Get unit label (abbreviation or name)
     *
     * @param int|null $baseUnitId
     * @return string
     */
    protected static function getUnitLabel($baseUnitId): string
    {
        if (!$baseUnitId) {
            return '';
        }

        $unit = Unit::find($baseUnitId);

        return $unit ? ($unit->abbreviation ?? $unit->name) : '';
    }
}
