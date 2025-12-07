<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Product;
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
                            ->required()
                            ->native(false),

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
                            ->get()
                            ->mapWithKeys(function ($product) {
                                return [
                                    $product->id => sprintf(
                                        '%s - ₱%s (Stock: %d)',
                                        $product->name,
                                        number_format($product->selling_price, 2),
                                        $product->stock
                                    )
                                ];
                            });
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        if (!$state) return;

                        $product = Product::find($state);
                        if (!$product) return;

                        // Get current cart items
                        $cartItems = $get('saleItems') ?? [];

                        // Check if product already exists in cart
                        $existingIndex = null;
                        foreach ($cartItems as $index => $item) {
                            if (isset($item['product_id']) && $item['product_id'] == $state) {
                                $existingIndex = $index;
                                break;
                            }
                        }

                        if ($existingIndex !== null) {
                            // Increment quantity if product exists
                            $cartItems[$existingIndex]['quantity'] = ($cartItems[$existingIndex]['quantity'] ?? 1) + 1;
                            $cartItems[$existingIndex]['subtotal'] =
                                $cartItems[$existingIndex]['quantity'] * $cartItems[$existingIndex]['unit_price'];
                        } else {
                            // Add new item to cart
                            $cartItems[] = [
                                'product_id' => $product->id,
                                'quantity' => 1,
                                'unit_price' => $product->selling_price,
                                'subtotal' => $product->selling_price,
                            ];
                        }

                        $set('saleItems', $cartItems);

                        // Calculate total
                        $total = collect($cartItems)->sum('subtotal');
                        $set('total', $total);

                        // Reset search
                        $set('product_search', null);
                    })
                    ->helperText('Select a product to add it to the cart')
                    ->columnSpanFull(),

                Placeholder::make('quick_add_hint')
                    ->content('💡 Tip: Selecting a product automatically adds it to your cart. If the product is already in the cart, its quantity will be increased.')
                    ->columnSpanFull(),
            ])
            ->columnSpan(1)
            ->collapsible()
            ->collapsed(false);
    }

    protected static function cartSection(): Component
    {
        return Section::make('Shopping Cart')
            ->schema([
                Repeater::make('saleItems')
                    ->relationship('saleItems')
                    ->schema([
                        Select::make('product_id')
                            ->label('Product')
                            ->options(Product::query()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->disabled()
                            ->dehydrated(),

                        TextInput::make('quantity')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                $unitPrice = $get('unit_price') ?? 0;
                                $set('subtotal', $state * $unitPrice);

                                // Update total
                                $parent = $get('../../saleItems') ?? [];
                                $total = collect($parent)->sum('subtotal');
                                $set('../../total', $total);
                            })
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
                    ->columns(4)
                    ->reorderable(false)
                    ->collapsible()
                    ->itemLabel(fn(array $state, int $index = 0): ?string =>
                    isset($state['product_id'])
                        ? sprintf(
                        '🛍️ #%d - %s × %d',
                        $index + 1,
                        Product::find($state['product_id'])?->name ?? 'Unknown',
                        $state['quantity'] ?? 1
                    )
                        : '🛍️ Item #' . ($index + 1)
                    )
                    ->deleteAction(
                        fn(Action $action) => $action
                            ->requiresConfirmation()
                            ->after(function (Get $get, Set $set) {
                                // Recalculate total after deletion
                                $items = $get('saleItems') ?? [];
                                $total = collect($items)->sum('subtotal');
                                $set('total', $total);
                            })
                    )
                    ->addable(false)
                    ->defaultItems(0)
                    ->columnSpanFull()
                    ->hidden(fn(Get $get) => empty($get('saleItems')))
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        // ADDED: Recalculate total whenever cart changes
                        $total = collect($state)->sum('subtotal');
                        $set('../../total', $total);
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
        return Grid::make(4)
            ->schema([

                TextInput::make('total')
                    ->numeric()
                    ->prefix('₱')
                    ->default(0)
                    ->disabled()
                    ->dehydrated()
                    ->required()
                    ->hiddenOn('forms'),

                TextInput::make('amount_paid')
                    ->label('Amount Paid')
                    ->numeric()
                    ->prefix('₱')
                    ->required()
                    ->live(debounce: 500)
                    ->afterStateUpdated(function ($state, Get $get, Set $set, $livewire) {
                        $total = $get('total') ?? 0;
                        $change = $state - $total;
                        $set('change', max(0, $change));

                        // Add validation error if insufficient
                        if ($state && $state < $total) {
                            $shortfall = $total - $state;
                            $livewire->addError('data.amount_paid', 'Insufficient payment! You need ₱' . number_format($shortfall, 2) . ' more.');
                        } else {
                            // Clear error if payment is sufficient
                            $livewire->resetErrorBag('data.amount_paid');
                        }
                    })
                    ->rule('numeric')
                    ->rule('required')
                    ->rule(function (Get $get) {
                        return function (string $attribute, $value, Closure $fail) use ($get) {
                            $total = $get('total') ?? 0;
                            if ($value < $total) {
                                $shortfall = $total - $value;
                                $fail('Insufficient payment! You need ₱' . number_format($shortfall, 2) . ' more.');
                            }
                        };
                    })
                    ->extraInputAttributes(['class' => 'text-lg'])
                    ->suffixActions([
                        Action::make('exactAmount')
                            ->label('Exact')
                            ->icon('heroicon-o-calculator')
                            ->action(function (Set $set, Get $get, $livewire) {
                                $total = $get('total') ?? 0;
                                $set('amount_paid', $total);
                                $set('change', 0);
                                // Clear error when exact amount is clicked
                                $livewire->resetErrorBag('data.amount_paid');
                            }),
                    ]),

                Placeholder::make('change_display')
                    ->label('Change')
                    ->content(fn(Get $get) => '₱' . number_format($get('change') ?? 0, 2))
                    ->extraAttributes(['class' => 'text-2xl font-bold text-success-600']),

                TextInput::make('change')
                    ->numeric()
                    ->prefix('₱')
                    ->disabled()
                    ->dehydrated()
                    ->default(0)
                    ->hidden(),
            ]);
    }
}
