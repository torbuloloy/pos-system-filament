<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('Email address')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('password')
                ->password()
                ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context) => $context === 'create')
                ->revealable()
                ->helperText('Leave empty to keep current password when editing'),

            Select::make('role')
                ->label('Role')
                ->required()
                ->options([
                    'admin' => 'Admin',
                    'cashier' => 'Cashier',
                ])
                ->default('cashier')
                ->native(false)
                ->reactive(),

            /* ✅ MASTER CHECKBOX */
            Checkbox::make('grant_all_permissions')
                ->label('Grant all permissions')
                ->helperText('Automatically select all permissions')
                ->reactive()
                ->hidden(fn ($get) => $get('role') === 'admin')
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $set(
                            'permissions',
                            Permission::pluck('name')->toArray()
                        );
                    } else {
                        $set('permissions', []);
                    }
                }),

            CheckboxList::make('permissions')
                ->label('Additional Permissions (Optional)')
                ->relationship('permissions', 'name')
                ->columns(2)
                ->searchable()
                ->options(
                    Permission::all()
                        ->mapWithKeys(fn ($permission) => [
                            $permission->name =>
                                str($permission->name)
                                    ->replace('_', ' ')
                                    ->title(),
                        ])
                        ->toArray()
                )
                ->helperText('Grant specific permissions beyond the role defaults')
                ->hidden(fn ($get) => $get('role') === 'admin'),
        ]);
    }
}
