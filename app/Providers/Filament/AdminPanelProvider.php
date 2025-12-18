<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Sales\SaleResource;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Rheyma Hardware')
            ->registration()
            ->favicon(asset('storage/computer.png'))
            ->defaultThemeMode(ThemeMode::Light)
            ->topNavigation()
            ->authMiddleware([
                \App\Http\Middleware\RedirectCashier::class,
            ])
            ->navigationItems([
                NavigationItem::make('POS')
                    ->url(fn () => SaleResource::getUrl('create'))
                    ->icon('heroicon-o-shopping-cart')
                    ->sort(-1)
                    ->visible(fn () => auth()->user()?->can('create_sales'))
                    ->isActiveWhen(fn () => request()->routeIs('filament.admin.resources.sales.sales.create')),
            ])
            ->globalSearch(false)
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn() => view('components.filament-clock'),
            )
            ->colors([
                'primary' => Color::Green,
                'secondary' => Color::Gray,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->navigationGroups([
                'People',
                'Configurations'
            ]);
    }
}
