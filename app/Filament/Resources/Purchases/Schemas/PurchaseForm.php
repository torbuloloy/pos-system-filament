<?php

namespace App\Filament\Resources\Purchases\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $product = Product::find($state);
                        if ($product) {
                            $set('cost_price', $product->cost_price);
                        }
                    })
                    ->columnSpan(2),

                TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->minValue(1)
                    ->default(0)
                    ->reactive()
                    ->afterStateUpdated(function ($state, $get, $set) {
                        $quantity = $state ?? 0;
                        $costPrice = $get('cost_price') ?? 0;
                        $set('total_amount', $quantity * $costPrice);
                    }),

                TextInput::make('cost_price')
                    ->numeric()
                    ->required()
                    ->prefix('₱')
                    ->reactive()
                    ->afterStateUpdated(function ($state, $get, $set) {
                        $quantity = $get('quantity') ?? 0;
                        $costPrice = $state ?? 0;
                        $set('total_amount', $quantity * $costPrice);
                    }),

                TextInput::make('total_amount')
                    ->label('Total Amount')
                    ->numeric()
                    ->prefix('₱')
                    ->disabled()
                    ->dehydrated()
                    ->columnSpanFull(),

                Hidden::make('user_id')
                    ->default(fn() => auth()->id()),
            ])
            ->columns(3);
    }
}
