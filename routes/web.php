<?php

use App\Http\Controllers\ReceiptController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::get('/', function (){
    return redirect('/admin/login');
});
Route::get('/401', function () {
    abort(401);
});
Route::get('/402', function () {
    abort(402);
});
Route::get('/419', function () {
    abort(419);
});
Route::get('/429', function () {
    abort(429);
});
Route::get('/500', function () {
    abort(500);
});
Route::get('/503', function () {
    abort(503);
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/admin/receipts/{sale}', [ReceiptController::class, 'show'])
        ->name('receipts.show');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
