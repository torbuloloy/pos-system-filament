<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Unit;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\WithPagination;

class ViewProduct extends ViewRecord
{
    use WithPagination;

    protected static string $resource = ProductResource::class;
    protected string $view = 'filament.view-product';

    public $changeTypeFilter = '';
    public $eventFilter = '';
    public $perPage = 10;
    public $selectedStockUnit = null;

    public function mount($record): void
    {
        parent::mount($record);
        $this->selectedStockUnit = $this->record->base_unit_id;
    }

    public function infolist(Schema $schema): Schema
    {
        $product = $this->record;

        return $schema
            ->columns(['lg' => 3])
            ->components([

                // === LEFT COLUMN (2/3 Width) ===
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Product Details')
                            ->icon('heroicon-m-information-circle')
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight('bold')
                                    ->size('lg'),

                                TextEntry::make('description')
                                    ->label('Description')
                                    ->placeholder('No description provided.')
                                    ->markdown(),
                            ])->collapsed(),

                        Section::make('Unit Configuration')
                            ->icon('heroicon-m-scale')
                            ->schema([
                                // Standard Units
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('baseUnit.name')
                                            ->label('Base Unit')
                                            ->badge()
                                            ->color('success')
                                            ->formatStateUsing(fn ($record) => $record->baseUnit->name . ' (' . ($record->baseUnit->abbreviation ?? '-') . ')'),

                                        TextEntry::make('purchaseUnit.name')
                                            ->label('Default Purchase')
                                            ->badge()
                                            ->color('info')
                                            ->formatStateUsing(fn ($record) => $record->purchaseUnit->name . ' • ' . $record->purchaseUnit->multiplier . 'x'),

                                        TextEntry::make('sellingUnit.name')
                                            ->label('Default Selling')
                                            ->badge()
                                            ->color('warning')
                                            ->formatStateUsing(fn ($record) => $record->sellingUnit->name . ' • ' . $record->sellingUnit->multiplier . 'x'),
                                    ]),

                                RepeatableEntry::make('additional_units')
                                    ->label('Additional Conversions (JSON)')
                                    ->schema([
                                        Grid::make(4)->schema([
                                            TextEntry::make('unit_id')
                                                ->label('Unit')
                                                ->formatStateUsing(fn ($state) => Unit::find($state)?->name ?? 'Unknown')
                                                ->icon('heroicon-m-cube'),

                                            TextEntry::make('type')
                                                ->badge()
                                                ->color(fn (string $state): string => match ($state) {
                                                    'sell' => 'success',
                                                    'purchase', 'buy' => 'info',
                                                    default => 'gray',
                                                })
                                                ->formatStateUsing(fn (string $state): string => strtoupper($state)),

                                            TextEntry::make('multiplier')
                                                ->suffix('x Base'),

                                            TextEntry::make('price')
                                                ->money('PHP')
                                                ->placeholder('-'),
                                        ]),
                                    ])
                                    ->grid(2)
                                    ->columnSpanFull()
                                    ->visible(fn ($record) => !empty($record->additional_units)),

                                RepeatableEntry::make('saleUnits')
                                    ->label('Sale Conversions (Relationship)')
                                    ->schema([
                                        Grid::make(3)->schema([
                                            TextEntry::make('name')->label('Unit')->icon('heroicon-m-cube'),
                                            TextEntry::make('pivot.multiplier')->label('Multiplier')->suffix('x'),
                                            TextEntry::make('pivot.price')->label('Price')->money('PHP'),
                                            /*TextEntry::make('quantity_calc') // Virtual field name
                                            ->label('Quantity')
                                                ->badge()
                                                ->color('success')
                                                ->state(function ($record) use ($product) {
                                                    $multiplier = $record->pivot->multiplier ?? 1;

                                                    if ($multiplier <= 0) return 0;
                                                    return number_format($product->stock / $multiplier, 2);
                                                }),*/
                                        ]),
                                    ])
                                    ->grid(2)
                                    ->visible(fn ($record) => $record->saleUnits->isNotEmpty()),
                            ])->collapsible(),
                    ]),

                // === RIGHT COLUMN (1/3 Width) ===
                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Inventory Status')
                            ->icon('heroicon-m-cube')
                            ->schema([
                                // 1. Base Stock
                                TextEntry::make('stock')
                                    ->label('Current Stock (Base)')
                                    ->size('lg')
                                    ->weight('bold')
                                    ->formatStateUsing(function ($record, $livewire) {
                                        $unitId = $livewire->selectedStockUnit ?? $record->base_unit_id;
                                        $stock = $record->getStockInUnit($unitId);
                                        $unit = Unit::find($unitId);
                                        return number_format($stock, 2) . ' ' . ($unit->abbreviation ?? $unit->name);
                                    })
                                    ->color(fn ($record) => match (true) {
                                        $record->stock <= $record->reorder_level => 'danger',
                                        $record->stock <= ($record->reorder_level * 1.5) => 'warning',
                                        default => 'success',
                                    }),

                                // 2. Converted Stock (Relationship Units) - FIXED
                                RepeatableEntry::make('saleUnits')
                                    ->label('Stock in Sale Units')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextEntry::make('name')
                                                ->label('Unit')
                                                ->icon('heroicon-m-archive-box'),

                                            TextEntry::make('calculated_stock')
                                                ->label('Quantity')
                                                ->badge()
                                                ->color('success')
                                                // 3. Pass $product into the closure
                                                ->state(function ($record) use ($product) {
                                                    // $record = The Unit (Child)
                                                    // $product = The Product (Parent)

                                                    $multiplier = $record->pivot->multiplier ?? 1;

                                                    if ($multiplier <= 0) return 0;

                                                    // Calculate: Parent Stock / Child Multiplier
                                                    return number_format($product->stock / $multiplier, 2);
                                                }),
                                        ]),
                                    ])
                                    ->contained(false)
                                    ->visible(fn ($record) => $record->saleUnits->isNotEmpty()),

                                // 3. Converted Stock (JSON Units) - Same Logic
                                RepeatableEntry::make('additional_units')
                                    ->label('Stock in Other Units (JSON)')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextEntry::make('unit_id')
                                                ->label('Unit')
                                                ->formatStateUsing(fn ($state) => Unit::find($state)?->name ?? 'Unknown')
                                                ->icon('heroicon-m-archive-box'),

                                            TextEntry::make('calculated_stock')
                                                ->label('Quantity')
                                                ->badge()
                                                ->color('info')
                                                ->state(function ($component) use ($product) {
                                                    $data = $component->getContainer()->getState();
                                                    $multiplier = $data['multiplier'] ?? 1;

                                                    if ($multiplier <= 0) return 0;

                                                    return number_format($product->stock / $multiplier, 2);
                                                }),
                                        ]),
                                    ])
                                    ->contained(false)
                                    ->visible(fn ($record) => !empty($record->additional_units)),

                            ])->collapsible(),

                        Section::make('Financials')
                            ->icon('heroicon-m-currency-dollar')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextEntry::make('cost_price')
                                        ->label('Cost Price')
                                        ->money('PHP'),

                                    TextEntry::make('selling_price')
                                        ->label('Selling Price')
                                        ->money('PHP')
                                        ->weight('bold'),

                                    TextEntry::make('profit')
                                        ->label('Profit')
                                        ->money('PHP')
                                        ->state(function ($record) {
                                            if (! $record?->selling_price || ! $record?->cost_price) {
                                                return 0;
                                            }

                                            return max(
                                                0,
                                                $record->selling_price - $record->cost_price
                                            );
                                        })
                                        ->color(fn ($state) => $state > 0 ? 'success' : 'danger')
                                        ->weight('bold'),

                                    TextEntry::make('tithe')
                                        ->label('Tithe (10%)')
                                        ->money('PHP')
                                        ->state(function ($record) {
                                            if (! $record?->selling_price || ! $record?->cost_price) {
                                                return 0;
                                            }

                                            $profit = $record->selling_price - $record->cost_price;

                                            return $profit > 0
                                                ? round($profit * 0.10, 2)
                                                : 0;
                                        })
                                        ->color('info'),
                                ]),
                            ])
                            ->collapsed(),

        Section::make('Metadata')
                            ->schema([
                                TextEntry::make('category.name')->label('Category'),
                                TextEntry::make('brand.name')->label('Brand'),
                                TextEntry::make('sku')->label('SKU')->copyable(),
                                TextEntry::make('barcode')->label('Barcode')->copyable(),
                            ])->collapsed(),
                    ]),
            ]);
    }
    public function updatedChangeTypeFilter() { $this->resetPage(); }
    public function updatedEventFilter() { $this->resetPage(); }
    public function updatedPerPage() { $this->resetPage(); }

    public function getFilteredActivities()
    {
        $query = \Spatie\Activitylog\Models\Activity::query()
            ->where('subject_type', 'App\\Models\\Product')
            ->where('subject_id', $this->record->id);

        if ($this->eventFilter) {
            $query->where('event', $this->eventFilter);
        }

        if ($this->changeTypeFilter) {
            $query->where(function ($q) {
                if ($this->changeTypeFilter === 'price') {
                    $q->whereRaw("JSON_EXTRACT(properties, '$.old.cost_price') IS NOT NULL")
                        ->orWhereRaw("JSON_EXTRACT(properties, '$.old.selling_price') IS NOT NULL");
                } elseif ($this->changeTypeFilter === 'stock_sold') {
                    $q->whereRaw("JSON_EXTRACT(properties, '$.old.stock') > JSON_EXTRACT(properties, '$.attributes.stock')");
                } elseif ($this->changeTypeFilter === 'restocked') {
                    $q->whereRaw("JSON_EXTRACT(properties, '$.old.stock') < JSON_EXTRACT(properties, '$.attributes.stock')");
                }
            });
        }

        return $query->latest()->paginate($this->perPage);
    }
    public function getChangeType($activity)
    {
        $attrs = $activity->properties['attributes'] ?? [];
        $old = $activity->properties['old'] ?? [];

        $changes = [];

        if (isset($old['cost_price']) && $old['cost_price'] != ($attrs['cost_price'] ?? null)) {
            $changes[] = 'Cost Price Updated';
        }

        if (isset($old['selling_price']) && $old['selling_price'] != ($attrs['selling_price'] ?? null)) {
            $changes[] = 'Selling Price Updated';
        }

        if (isset($old['stock']) && $old['stock'] != ($attrs['stock'] ?? null)) {
            $oldStock = $old['stock'];
            $newStock = $attrs['stock'] ?? 0;
            $diff = abs($newStock - $oldStock);

            if ($newStock > $oldStock) {
                $changes[] = '📦 Restocked (+' . number_format($diff, 2) . ')';
            } else {
                $changes[] = '🛍️ Stock Sold (-' . number_format($diff, 2) . ')';
            }
        }

        if ($activity->event === 'created') {
            return null;
        }

        return empty($changes) ? null : implode(' | ', $changes);
    }


    public function getOldValues($activity)
    {
        // (Keep your existing logic)
        $old = $activity->properties['old'] ?? [];
        $values = [];
        if (isset($old['cost_price'])) $values[] = 'Cost: ₱' . number_format($old['cost_price'], 2);
        if (isset($old['selling_price'])) $values[] = 'Selling: ₱' . number_format($old['selling_price'], 2);
        if (isset($old['stock'])) $values[] = 'Stock: ' . number_format($old['stock'], 2);
        return empty($values) ? '-' : implode(' | ', $values);
    }

    public function getNewValues($activity)
    {
        // (Keep your existing logic)
        $attrs = $activity->properties['attributes'] ?? [];
        $old = $activity->properties['old'] ?? [];
        $values = [];
        if (isset($old['cost_price']) && isset($attrs['cost_price']) && $old['cost_price'] != $attrs['cost_price']) $values[] = 'Cost: ₱' . number_format($attrs['cost_price'], 2);
        if (isset($old['selling_price']) && isset($attrs['selling_price']) && $old['selling_price'] != $attrs['selling_price']) $values[] = 'Selling: ₱' . number_format($attrs['selling_price'], 2);
        if (isset($old['stock']) && isset($attrs['stock']) && $old['stock'] != $attrs['stock']) $values[] = 'Stock: ' . number_format($attrs['stock'], 2);
        return empty($values) ? '-' : implode(' | ', $values);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}
