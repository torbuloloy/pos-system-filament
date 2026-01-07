<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Product;
use App\Models\Unit;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                self::headerSection(),
                Grid::make(3)
                    ->schema([
                        self::productSearchSection(),
                        self::cartSection(),
                    ]),
                self::paymentDetailsSection(),
            ])
            ->columns(1);
    }

    protected static function headerSection(): Component
    {
        return Section::make('Sale Information')
            ->schema([
                Grid::make(4)
                    ->schema([
                        TextInput::make('invoice_number')
                            ->default(fn() => 'INV-' . strtoupper(uniqid()))
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true),

                        DateTimePicker::make('sold_at')
                            ->label('Date & Time')
                            ->default(now())
                            //->disabled()
                            ->timezone('Asia/Manila')
                            ->required(),

                        Select::make('customer_id')
                            ->label('Customer (Optional)')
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
                                'cash' => '💵 Cash',
                                'card' => '💳 Card',
                                'gcash' => '📱 GCash',
                            ])
                            ->default('cash')
                            ->required()
                            ->native(false),

                        Hidden::make('user_id')
                            ->default(Auth::id()),
                    ]),
            ])
            ->collapsible()
            ->collapsed(true);
    }

    protected static function productSearchSection(): Component
    {
        return Section::make('Add Products')
            ->schema([
                Select::make('product_search')
                    ->label('Search Products')
                    ->placeholder('Type to search products...')
                    ->options(function () {
                        return Product::query()
                            ->where('stock', '>', 0)
                            ->with('sellingUnit')
                            ->get()
                            ->mapWithKeys(function ($product) {
                                $unit = $product->sellingUnit;
                                $stockInSellingUnit = $product->getStockInUnit($product->selling_unit_id);

                                return [
                                    $product->id => sprintf(
                                        '%s - ₱%s per %s (Stock: %s %s)',
                                        $product->name,
                                        number_format($product->selling_price, 2),
                                        $unit->abbreviation ?? $unit->name,
                                        number_format($stockInSellingUnit, 2),
                                        $unit->abbreviation ?? $unit->name
                                    )
                                ];
                            });
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        if (!$state) return;

                        $product = Product::with(['sellingUnit', 'saleUnits'])->find($state);
                        if (!$product) return;

                        // Get current cart items
                        $cartItems = $get('saleItems') ?? [];

                        // Check if product already exists in cart with same unit
                        $existingIndex = null;
                        foreach ($cartItems as $index => $item) {
                            if (isset($item['product_id']) &&
                                $item['product_id'] == $state &&
                                $item['unit_id'] == $product->selling_unit_id) {
                                $existingIndex = $index;
                                break;
                            }
                        }

                        if ($existingIndex !== null) {
                            // Increment quantity if product exists with same unit
                            $cartItems[$existingIndex]['quantity'] = ($cartItems[$existingIndex]['quantity'] ?? 1) + 1;
                            $cartItems[$existingIndex]['subtotal'] =
                                $cartItems[$existingIndex]['quantity'] * $cartItems[$existingIndex]['unit_price'];
                        } else {
                            // Add new item to cart with default selling unit
                            $cartItems[] = [
                                'product_id' => $product->id,
                                'unit_id' => $product->selling_unit_id,
                                'quantity' => 1,
                                'unit_price' => $product->selling_price,
                                'subtotal' => $product->selling_price,
                            ];
                        }

                        $set('saleItems', $cartItems);

                        // Calculate total
                        $subtotal = collect($cartItems)->sum('subtotal');
                        $discount = $get('discount') ?? 0;

                        $set('subtotal', $subtotal);
                        $set('total', max(0, $subtotal - $discount));


                        // Reset search
                        $set('product_search', null);
                    })
                    ->columnSpanFull(),
            ])
            ->columnSpan(1)
            ->collapsible()
            ->collapsed(false);
    }

    protected static function cartSection(): Component
    {
        return Section::make('Shopping Carts')
            ->schema([
                    Repeater::make('saleItems')
                        //->relationship('saleItems')
                        ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->options(Product::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                if (!$state) return;

                                $product = Product::find($state);
                                if (!$product) return;

                                // Set default unit to selling unit
                                $set('unit_id', $product->selling_unit_id);
                                $set('unit_price', $product->selling_price);

                                $quantity = $get('quantity') ?? 1;
                                $set('subtotal', $quantity * $product->selling_price);
                            })
                            ->disabled(fn (Get $get) => $get('../../') !== null)
                            ->dehydrated(),

                        Select::make('unit_id')
                            ->label('Unit')
                            ->options(function (Get $get) {
                                $productId = $get('product_id');
                                if (!$productId) return [];

                                $product = Product::with(['sellingUnit', 'saleUnits'])->find($productId);
                                if (!$product) return [];

                                $units = collect([]);

                                // Add selling unit
                                $units->put(
                                    $product->selling_unit_id,
                                    $product->sellingUnit->name . ' (' . ($product->sellingUnit->abbreviation ?? '') . ')'
                                );

                                // Add additional sale units from pivot
                                foreach ($product->saleUnits as $unit) {
                                    $units->put(
                                        $unit->id,
                                        $unit->name . ' (' . ($unit->abbreviation ?? '') . ')'
                                    );
                                }

                                return $units;
                            })
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                if (!$state) return;

                                $productId = $get('product_id');
                                if (!$productId) return;

                                $product = Product::with(['saleUnits'])->find($productId);
                                if (!$product) return;

                                // Get price for this unit
                                $price = $product->selling_price; // Default

                                // Check if this unit has a custom price in pivot
                                $pivotUnit = $product->saleUnits->where('id', $state)->first();
                                if ($pivotUnit && $pivotUnit->pivot->price) {
                                    $price = $pivotUnit->pivot->price;
                                } elseif ($state == $product->selling_unit_id) {
                                    $price = $product->selling_price;
                                }

                                $set('unit_price', $price);

                                $quantity = $get('quantity') ?? 1;
                                $set('subtotal', $quantity * $price);

                                // Update parent total
                                $parent = $get('../../saleItems') ?? [];

                                $subtotal = collect($parent)->sum('subtotal');
                                $discount = $get('../../discount') ?? 0;

                                $set('../../subtotal', $subtotal);
                                $set('../../total', max(0, $subtotal - $discount));

                            })
                            ->helperText(function (Get $get) {
                                $productId = $get('product_id');
                                $unitId = $get('unit_id');

                                if (!$productId || !$unitId) return null;

                                $product = Product::find($productId);
                                if (!$product) return null;

                                try {
                                    $availableStock = $product->getStockInUnit($unitId);
                                    $unit = Unit::find($unitId);

                                    return '📦 Available: ' . number_format($availableStock, 2) . ' ' . ($unit->abbreviation ?? $unit->name);
                                } catch (\Exception $e) {
                                    return null;
                                }
                            }),

                        TextInput::make('quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(0.01)
                            ->step(0.01)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                $unitPrice = $get('unit_price') ?? 0;
                                $set('subtotal', $state * $unitPrice);

                                // Update total
                                $parent = $get('../../saleItems') ?? [];

                                $subtotal = collect($parent)->sum('subtotal');
                                $discount = $get('../../discount') ?? 0;

                                $set('../../subtotal', $subtotal);
                                $set('../../total', max(0, $subtotal - $discount));

                            })
                            ->rules([
                                fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                    $productId = $get('product_id');
                                    $unitId = $get('unit_id');

                                    if (!$productId || !$unitId) return;

                                    $product = Product::find($productId);
                                    if (!$product) return;

                                    try {
                                        $availableStock = $product->getStockInUnit($unitId);
                                        $unit = Unit::find($unitId);

                                        if ($value > $availableStock) {
                                            $fail(
                                                'Insufficient stock! Available: ' .
                                                number_format($availableStock, 2) . ' ' .
                                                ($unit->abbreviation ?? $unit->name)
                                            );
                                        }
                                    } catch (\Exception $e) {
                                        $fail('Error checking stock: ' . $e->getMessage());
                                    }
                                },
                            ])
                            ->suffixIcon('heroicon-o-plus-circle')
                            ->extraInputAttributes(['class' => 'text-center']),

                        TextInput::make('unit_price')
                            ->label('Price')
                            ->numeric()
                            ->prefix('₱')
                            ->required()
                            ->disabled()
                            ->dehydrated(),

                        TextInput::make('subtotal')
                            ->numeric()
                            ->prefix('₱')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->extraInputAttributes(['class' => 'font-bold']),
                    ])
                    ->columns(5)
                    ->reorderable(false)
                    ->collapsible()
                    ->itemLabel(function (array $state, int $index = 0): ?string {
                        if (!isset($state['product_id'])) {
                            return '🛍️ Item #' . ($index + 1);
                        }

                        $product = Product::find($state['product_id']);
                        $unit = isset($state['unit_id']) ? Unit::find($state['unit_id']) : null;

                        return sprintf(
                            '🛍️ #%d - %s × %s %s',
                            $index + 1,
                            $product?->name ?? 'Unknown',
                            $state['quantity'] ?? 1,
                            $unit ? ($unit->abbreviation ?? $unit->name) : ''
                        );
                    })
                    ->deleteAction(
        fn(Action $action) => $action
            ->requiresConfirmation()
            ->after(function (Get $get, Set $set) {
                // Recalculate total after deletion
                $items = $get('saleItems') ?? [];

                $subtotal = collect($items)->sum('subtotal');
                $discount = $get('discount') ?? 0;

                $set('subtotal', $subtotal);
                $set('total', max(0, $subtotal - $discount));

            })
    )
        ->addable(false)
        ->defaultItems(0)
        ->columnSpanFull()
        ->hidden(fn(Get $get) => empty($get('saleItems')))
        ->live()
                        ->afterStateUpdated(function ($state, Get $get, Set $set, $livewire) {
                            $subtotal = $get('subtotal') ?? 0;
                            $discount = max(0, min($state, $subtotal));

                            $total = max(0, $subtotal - $discount);
                            $amountPaid = $get('amount_paid') ?? 0;

                            $set('discount', $discount);
                            $set('total', $total);

                            // ✅ FORCE change recalculation
                            $set('change', max(0, $amountPaid - $total));

                            // ✅ Force validation refresh
                            if ($amountPaid < $total) {
                                $livewire->addError(
                                    'data.amount_paid',
                                    'Insufficient payment! You need ₱' . number_format($total - $amountPaid, 2)
                                );
                            } else {
                                $livewire->resetErrorBag('data.amount_paid');
                            }
                        }),

                Placeholder::make('empty_cart')
                    ->content('🛒 Your cart is empty. Search and select products above to add them.')
                    ->hidden(fn(Get $get) => !empty($get('saleItems')))
                    ->columnSpanFull(),
            ])
            ->headerActions([
        Action::make('clearCart')
            ->label('Clear Cart')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->action(function (Set $set) {
                $set('saleItems', []);
                $set('total', 0);
                $set('amount_paid', 0);
                $set('change', 0);
            })
            ->visible(fn(Get $get) => !empty($get('saleItems'))),
    ])
        ->columnSpan(2)
        ->collapsible()
        ->collapsed(false);
    }

    protected static function paymentDetailsSection(): Component
    {
        return Grid::make(4)->schema([

            TextInput::make('subtotal')
                ->numeric()
                ->prefix('₱')
                ->disabled()
                ->dehydrated()
                ->default(0)
                ->label('Subtotal'),

            TextInput::make('discount')
                ->numeric()
                ->prefix('₱')
                ->default(0)
                ->label('Discount (optional)')
                ->live(debounce: 500)
                ->dehydrated()
                ->afterStateUpdated(function ($state, Get $get, Set $set, $livewire) {

                    $subtotal   = $get('subtotal') ?? 0;
                    $charge     = $get('charge') ?? 0;
                    $amountPaid = $get('amount_paid') ?? 0;

                    $discount = max(0, min($state, $subtotal));

                    $total = ($subtotal - $discount) + $charge;

                    $set('discount', $discount);
                    $set('total', $total);
                    $set('change', $amountPaid - $total);

                    if ($amountPaid < $total) {
                        $livewire->addError(
                            'data.amount_paid',
                            'Insufficient payment! You need ₱' . number_format($total - $amountPaid, 2)
                        );
                    } else {
                        $livewire->resetErrorBag('data.amount_paid');
                    }
                }),

            TextInput::make('charge')
                ->label('Charge / Delivery / Service (optional)')
                ->numeric()
                ->prefix('₱')
                ->default(0)
                ->dehydrated()
                ->live(debounce: 500)
                ->afterStateUpdated(function ($state, Get $get, Set $set, $livewire) {

                    $subtotal   = $get('subtotal') ?? 0;
                    $discount   = $get('discount') ?? 0;
                    $amountPaid = $get('amount_paid') ?? 0;

                    $charge = max(0, $state);

                    $total = ($subtotal - $discount) + $charge;

                    $set('charge', $charge);
                    $set('total', $total);
                    $set('change', $amountPaid - $total);

                    if ($amountPaid < $total) {
                        $livewire->addError(
                            'data.amount_paid',
                            'Insufficient payment! You need ₱' . number_format($total - $amountPaid, 2)
                        );
                    } else {
                        $livewire->resetErrorBag('data.amount_paid');
                    }
                }),

            TextInput::make('total')
                ->numeric()
                ->prefix('₱')
                ->disabled()
                ->dehydrated()
                ->required(),

            TextInput::make('amount_paid')
                ->label('Amount Paid')
                ->numeric()
                ->prefix('₱')
                ->required()
                ->live(debounce: 500)
                ->afterStateUpdated(function ($state, Get $get, Set $set, $livewire) {

                    $total = $get('total') ?? 0;

                    $set('change', $state - $total);

                    if ($state < $total) {
                        $livewire->addError(
                            'data.amount_paid',
                            'Insufficient payment! You need ₱' . number_format($total - $state, 2)
                        );
                    } else {
                        $livewire->resetErrorBag('data.amount_paid');
                    }
                }),

            Placeholder::make('change_display')
                ->label('Change')
                ->content(fn (Get $get) => '₱' . number_format($get('change') ?? 0, 2))
                ->extraAttributes(['class' => 'text-2xl font-bold text-success-600']),

            Hidden::make('change')->default(0),
        ]);
    }
}
