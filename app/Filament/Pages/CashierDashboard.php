<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class CashierDashboard extends Page
{
    protected string $view = 'filament.pages.cashier-dashboard';

    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Cashier Dashboard';
    protected static ?string $slug = 'cashier-dashboard';

    /** 🔐 Restrict access */
    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('cashier');
    }

    /** 🧭 Hide from sidebar if not cashier */
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole('cashier');
    }

}
