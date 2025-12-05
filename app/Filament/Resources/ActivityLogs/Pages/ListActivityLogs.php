<?php

namespace App\Filament\Resources\ActivityLogs\Pages;

use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;

class ListActivityLogs extends ListRecords
{
    protected static string $resource = ActivityLogResource::class;

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('causer.name')->label('User'),
            TextColumn::make('description'),
            TextColumn::make('subject_type')->label('Model'),
            TextColumn::make('created_at')->dateTime(),
        ];
    }
    protected function getHeaderActions(): array
    {
        return [
            //CreateAction::make(),
        ];
    }
}
