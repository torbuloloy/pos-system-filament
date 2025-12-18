<?php

namespace App\Http\Middleware;

use App\Filament\Resources\Sales\SaleResource;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectCashier
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is a cashier and not already on the sales create page
        if ($user && $user->hasRole('cashier')) {
            $createSaleUrl = SaleResource::getUrl('create');

            // Allow access only to sales create page
            if (!$request->is('admin/sales/create*') && !$request->is('admin/logout')) {
                return redirect($createSaleUrl);
            }
        }

        return $next($request);
    }
}
