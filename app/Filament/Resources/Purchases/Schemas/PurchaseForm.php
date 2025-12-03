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
                    ->required(),

                Repeater::make('items')
                    ->schema([
                        Select::make('product_id')
                            ->options(Product::all()->pluck('name', 'id'))
                            ->required(),

                        TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->reactive(),

                        TextInput::make('cost_price')
                            ->numeric()
                            ->required()
                            ->reactive(),

                    ])
                    ->columns(3)
                    ->reactive()
                    ->afterStateUpdated(function ($state, $get, $set) {
                        $total = 0;
                        foreach ($get('items') ?? [] as $item) {
                            $total += ($item['quantity'] ?? 0) * ($item['cost_price'] ?? 0);
                        }
                        $set('total_amount', $total);
                    }),

                TextInput::make('total_amount')
                ->label('Total Amount')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(),


                Hidden::make('user_id')
                    ->default(fn() => auth()->id()),
            ]);
    }
}
