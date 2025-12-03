<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('contact_person'),
                TextInput::make('phone')
                    ->tel()
                    ->prefix('+63')
                    ->maxLength(10),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('address'),
            ]);
    }
}
