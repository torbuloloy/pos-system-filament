<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) {
            if ($user->role === 'admin' && ! $user->hasRole('admin')) {
                $user->syncRoles(['admin']);
            }

            return $user->hasRole('admin') ? true : null;
        });
      /*  FilamentView::registerRenderHook(
            PanelsRenderHook::TOPBAR_END,
            fn (): string => Blade::render('<div class="text-sm text-gray-600 dark:text-gray-400">
            <span id="current-datetime"></span>
        </div>
        <script>
            function updateDateTime() {
                const now = new Date();
                const options = {
                    year: "numeric",
                    month: "long",
                    day: "numeric",
                    hour: "2-digit",
                    minute: "2-digit",
                    second: "2-digit"
                };
                document.getElementById("current-datetime").textContent = now.toLocaleString("en-US", options);
            }
            updateDateTime();
            setInterval(updateDateTime, 1000);
        </script>')
        );*/
    }
}
