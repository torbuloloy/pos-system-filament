{{-- Create this file: resources/views/filament/resources/sales/pages/create-sale.blade.php --}}

<x-filament-panels::page>
    {{-- This extends the default Filament create page --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Listen for the print-receipt event from Livewire
            window.addEventListener('print-receipt', (event) => {
                const saleId = event.detail.saleId;

                console.log('Print receipt triggered for sale ID:', saleId); // Debug log

                // Open receipt in new window (small popup optimized for receipts)
                const receiptWindow = window.open(
                    '/admin/receipts/' + saleId,
                    'Receipt',
                    'width=300,height=600,scrollbars=yes'
                );

                // Focus the new window
                if (receiptWindow) {
                    receiptWindow.focus();
                } else {
                    // If popup was blocked, show notification
                    alert('Please allow popups to print receipts');
                }
            });
        });
    </script>
</x-filament-panels::page>
