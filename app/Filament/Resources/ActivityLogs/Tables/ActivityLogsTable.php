<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_name')
                    ->label('Log Type')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'product'     => 'success',
                        'brand', 'user', 'categories' => 'info',
                        'sale', 'purchase' => 'danger',
                        'customer'    => 'primary',
                        default       => 'gray',
                    }),


                TextColumn::make('description')
                    ->label('Activity')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('causer.name')
                    ->label('User')
                    ->searchable()
                    ->sortable()
                    ->default('System'),
                    //->description(fn ($record) => $record->causer?->email),

                TextColumn::make('event')
                    ->label('Event')
                    ->badge()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Date & Time')
                    ->dateTime('M d, Y h:i A')
                    ->timezone('Asia/Manila')
                    ->sortable()
                    ->description(fn ($record) => $record->created_at->diffForHumans()),
            ])
            ->filters([
                //
            ])
            ->defaultSort('created_at', 'desc');
    }
}
