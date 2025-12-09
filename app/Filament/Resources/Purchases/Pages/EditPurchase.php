<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EditPurchase extends EditRecord
{
    protected static string $resource = PurchaseResource::class;


    public function getHeader(): ?\Illuminate\Contracts\View\View
    {
        return view('filament.sales.critical-warning');
    }
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Delete')
                ->requiresConfirmation()
                ->modalHeading('Delete Purchase - Admin Authorization Required')
                ->modalDescription('Are you sure you want to void this sale? Stock will be restored.')
                ->form([
                    TextInput::make('admin_email')
                        ->label('Admin Email')
                        ->email()
                        ->required()
                        ->autofocus(),
                    TextInput::make('admin_password')
                        ->label('Admin Password')
                        ->password()
                        ->required()
                        ->revealable(),
                ])
                ->action(function (array $data, $record) {
                    // Verify admin credentials
                    $credentials = [
                        'email' => $data['admin_email'],
                        'password' => $data['admin_password'],
                    ];

                    // Use a separate guard check without logging in
                    if (!Auth::validate($credentials)) {
                        Notification::make()
                            ->danger()
                            ->title('Authentication Failed')
                            ->body('Invalid admin credentials.')
                            ->send();

                        return;
                    }

                    $admin = \App\Models\User::where('email', $data['admin_email'])->first();

                    if (!$admin || !$admin->hasRole('admin')) {
                        Notification::make()
                            ->danger()
                            ->title('Unauthorized')
                            ->body('Only administrators can void sales.')
                            ->send();

                        return;
                    }

                    $product = Product::find($record->product_id);
                    if ($product) {
                        $product->decrement('stock', $record->quantity);
                    }

                    $record->delete();

                    Notification::make()
                        ->success()
                        ->title('Purchase deleted')
                        ->body('The purchase has been deleted and stock has been restored.')
                        ->send();
                }),
        ];
    }
    protected function afterSave(): void
    {

        foreach ($this->record->getOriginal('items') ?? [] as $oldItem) {
            $product = $oldItem->product;
            $product->stock -= $oldItem->quantity;
            $product->save();
        }

        foreach ($this->record->items ?? [] as $item) {
            if ($item->product) {
                $product = $item->product;
                $product->stock += $item->quantity;
                $product->save();
            }
        }
    }

    public static function afterUpdate(Model $record): void
    {
        $originalQuantity = $record->getOriginal('quantity');
        $newQuantity = $record->quantity;

        $difference = $newQuantity - $originalQuantity;

        $product = Product::find($record->product_id);
        if ($product && $difference != 0) {
            $product->increment('stock', $difference);
        }
    }
    protected function getRedirectUrl(): string{
        return $this->getResource()::getUrl('index');
    }

}
