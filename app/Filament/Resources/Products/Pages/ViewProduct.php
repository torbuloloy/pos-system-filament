<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class ViewProduct extends ViewRecord implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = ProductResource::class;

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

    public function table(Table $table): Table
    {
        return $table
            ->heading('Price & Stock History')
            ->query(
                \Spatie\Activitylog\Models\Activity::query()
                    ->where('subject_type', \App\Models\Product::class)
                    ->where('subject_id', $this->record->id)
                    ->whereIn('event', ['updated', 'created'])
                    ->latest()
            )
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),

                TextColumn::make('causer.name')
                    ->label('User')
                    ->default('System')
                    ->badge()
                    ->color('info'),

                TextColumn::make('event')
                    ->label('Action')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => ucfirst($state)),

                TextColumn::make('properties')
                    ->label('Change Type')
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        $attrs = $state['attributes'] ?? [];
                        $old = $state['old'] ?? [];

                        $changes = [];

                        if (isset($old['cost_price']) && $old['cost_price'] != ($attrs['cost_price'] ?? null)) {
                            $changes[] = 'Cost Price';
                        }
                        if (isset($old['selling_price']) && $old['selling_price'] != ($attrs['selling_price'] ?? null)) {
                            $changes[] = 'Selling Price';
                        }
                        if (isset($old['stock']) && $old['stock'] != ($attrs['stock'] ?? null)) {
                            $oldStock = $old['stock'];
                            $newStock = $attrs['stock'] ?? 0;
                            if ($newStock > $oldStock) {
                                $changes[] = 'Restocked';
                            } else {
                                $changes[] = 'Stock Sold';
                            }
                        }

                        return empty($changes) ? 'Initial Entry' : implode(', ', $changes);
                    })
                    ->color(fn ($state) => 'primary'),

                TextColumn::make('properties')
                    ->label('Old Value')
                    ->formatStateUsing(function ($state) {
                        $old = $state['old'] ?? [];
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
                    }),

                TextColumn::make('properties')
                    ->label('New Value')
                    ->formatStateUsing(function ($state) {
                        $attrs = $state['attributes'] ?? [];
                        $old = $state['old'] ?? [];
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
                    })
                    ->weight('bold')
                    ->color('success'),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\DeleteAction::make(),
        ];
    }
}
