<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Livewire\WithPagination;

class ViewProduct extends ViewRecord
{
    use WithPagination;

    protected static string $resource = ProductResource::class;
    protected string $view = 'filament.view-product';
    public $changeTypeFilter = '';
    public $eventFilter = '';
    public $perPage = 10;
    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Product Name')
                                    ->weight('bold')
                                    ->size('lg'),
                                TextEntry::make('sku')
                                    ->label('SKU')
                                    ->copyable()
                                    ->badge(),
                                TextEntry::make('barcode')
                                    ->copyable()
                                    ->badge(),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('category.name')
                                    ->label('Category')
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('brand.name')
                                    ->label('Brand')
                                    ->badge()
                                    ->color('warning'),
                                TextEntry::make('unit.name')
                                    ->label('Unit')
                                    ->badge()
                                    ->color('success'),
                            ]),
                    ]),

                Section::make('Pricing & Stock')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('cost_price')
                                    ->money('PHP')
                                    ->label('Current Cost Price'),
                                TextEntry::make('selling_price')
                                    ->money('PHP')
                                    ->label('Current Selling Price'),
                                TextEntry::make('stock')
                                    ->badge()
                                    ->label('Current Stock')
                                    ->color(fn ($record) => match (true) {
                                        $record->stock <= $record->reorder_level => 'danger',
                                        $record->stock <= ($record->reorder_level * 1.5) => 'warning',
                                        default => 'success',
                                    }),
                                TextEntry::make('reorder_level')
                                    ->label('Reorder Level'),
                            ]),
                    ]),
            ]);
    }

    public function updatedChangeTypeFilter()
    {
        $this->resetPage();
    }

    public function updatedEventFilter()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function getFilteredActivities()
    {
        $query = \Spatie\Activitylog\Models\Activity::query()
            ->where('subject_type', 'App\\Models\\Product')
            ->where('subject_id', $this->record->id);

        // Filter by event (created/updated)
        if ($this->eventFilter) {
            $query->where('event', $this->eventFilter);
        }

        // Filter by change type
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
            if ($newStock > $oldStock) {
                $changes[] = '📦 Restocked';
            } else {
                $changes[] = '🛍️ Stock Sold';
            }
        }

        return empty($changes) ? '✨ Initial Entry' : implode(', ', $changes);
    }

    public function getOldValues($activity)
    {
        $old = $activity->properties['old'] ?? [];
        $values = [];

        if (isset($old['cost_price'])) {
            $values[] = 'Cost: ₱' . number_format($old['cost_price'], 2);
        }
        if (isset($old['selling_price'])) {
            $values[] = 'Selling: ₱' . number_format($old['selling_price'], 2);
        }
        if (isset($old['stock'])) {
            $values[] = 'Stock: ' . $old['stock'];
        }

        return empty($values) ? '-' : implode(' | ', $values);
    }

    public function getNewValues($activity)
    {
        $attrs = $activity->properties['attributes'] ?? [];
        $old = $activity->properties['old'] ?? [];
        $values = [];

        if (isset($old['cost_price']) && isset($attrs['cost_price']) && $old['cost_price'] != $attrs['cost_price']) {
            $values[] = 'Cost: ₱' . number_format($attrs['cost_price'], 2);
        }
        if (isset($old['selling_price']) && isset($attrs['selling_price']) && $old['selling_price'] != $attrs['selling_price']) {
            $values[] = 'Selling: ₱' . number_format($attrs['selling_price'], 2);
        }
        if (isset($old['stock']) && isset($attrs['stock']) && $old['stock'] != $attrs['stock']) {
            $values[] = 'Stock: ' . $attrs['stock'];
        }

        return empty($values) ? '-' : implode(' | ', $values);
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\DeleteAction::make(),
        ];
    }
}
