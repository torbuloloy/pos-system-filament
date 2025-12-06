<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                self::saleInformationSection(),
                self::saleItemsSection(),
                self::paymentDetailsSection(),
            ])
            ->columns(1);
    }

    protected static function saleInformationSection(): Component
    {
        return Section::make('Sale Information')
            ->schema([
                TextInput::make('invoice_number')
                    ->default(fn () => 'INV-' . strtoupper(uniqid()))
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Textarea::make('address')
                            ->rows(2),
                    ])
                    ->nullable(),

                Select::make('payment_method')
                    ->options([
                        'cash' => 'Cash',
                        'card' => 'Card',
                        'gcash' => 'GCash',
                    ])
                    ->default('cash')
                    ->required()
                    ->native(false),

                Hidden::make('user_id')
                    ->default(Auth::id()),

                DateTimePicker::make('sold_at')
                    ->default(now())
                    ->required()
                    ->native(false),
            ])
            ->collapsed()
            ->columns(2);
    }

    protected static function saleItemsSection(): Component
    {
        return Section::make('Sale Items')
            ->schema([
                Repeater::make('saleItems')
                    ->relationship('saleItems')
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->options(Product::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $product = Product::find($state);
                                    if ($product) {
                                        $set('unit_price', $product->selling_price);
                                        $set('quantity', 1);
                                        $set('subtotal', $product->selling_price);
                                    }
                                }
                            })
                            ->columnSpan(2),

                        TextInput::make('quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $unitPrice = $get('unit_price') ?? 0;
                                $set('subtotal', $state * $unitPrice);
                            }),

                        TextInput::make('unit_price')
                            ->numeric()
                            ->prefix('₱')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                $quantity = $get('quantity') ?? 1;
                                $set('subtotal', $state * $quantity);
                            }),

                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('₱')
                            ->disabled()
                            ->dehydrated()
                            ->required(),
                    ])
                    ->columns(5)
                    ->defaultItems(1)
                    ->collapsible()
                    ->cloneable()
                    ->itemLabel(fn (array $state): ?string =>
                    isset($state['product_id'])
                        ? Product::find($state['product_id'])?->name
                        : null
                    )
                    ->deleteAction(
                        fn (Action $action) => $action->requiresConfirmation()
                    )
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $total = collect($state)->sum('subtotal');
                        $set('total', $total);
                    })
                    ->addActionLabel('Add Item')
                    ->columnSpanFull(),
            ])
            ->collapsible()
            ->persistCollapsed()
            ->collapsed(false);
    }

    protected static function paymentDetailsSection(): Component
    {
        return Section::make('Payment Details')
            ->schema([
                TextInput::make('total')
                    ->numeric()
                    ->prefix('₱')
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->live(),

                TextInput::make('amount_paid')
                    ->numeric()
                    ->prefix('₱')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $get, callable $set) {
                        $total = $get('total') ?? 0;
                        $change = $state - $total;
                        $set('change', max(0, $change));
                    }),

                TextInput::make('change')
                    ->numeric()
                    ->prefix('₱')
                    ->disabled()
                    ->dehydrated()
                    ->default(0),

                Textarea::make('notes')
                    ->columnSpanFull()
                    ->rows(2),
            ])
            ->columns(3);
    }
}
