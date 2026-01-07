<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->invoice_number }}</title>
    <style>
        /* RESET & BASICS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        @page {
            size: 58mm auto; /* Auto height */
            margin: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f0f0;
            color: #000;
        }

        /* MAIN RECEIPT CONTAINER */
        .receipt {
            width: 58mm;
            background-color: #fff;
            margin: 0 auto;
            padding: 4mm;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center; /* Global Center Alignment */
        }

        /* TYPOGRAPHY UTILITIES */
        .font-mono { font-family: monospace; }
        .bold { font-weight: 500; }
        .heavy { font-weight: 800; }

        .text-xs { font-size: 9pt; }
        .text-sm { font-size: 10pt; }
        .text-md { font-size: 11pt; }
        .text-lg { font-size: 14pt; }
        .text-xl { font-size: 16pt; }

        /* SEPARATORS */
        .divider {
            border-top: 1px dashed #333;
            margin: 8px 0;
            width: 100%;
        }
        .divider-solid {
            border-top: 2px solid #000;
            margin: 8px 0;
            width: 100%;
        }

        /* HEADER */
        .store-name {
            text-transform: uppercase;
            line-height: 1.1;
            margin-bottom: 4px;
        }
        .slip-type {
            display: inline-block;
            border: 2px solid #000;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10pt;
            font-weight: 800;
            margin: 5px 0;
        }

        .info-row {
            font-family: monospace;
            font-size: 9pt;
            line-height: 1.4;
            white-space: nowrap;
        }


        /* ITEMS TABLE */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table.items td {
            padding-top: 4px;
            text-align: center; /* Center table cells */
        }
        .item-name {
            font-size: 10pt;
            font-weight: 600;
            display: block;
        }
        .item-math {
            font-size: 9pt;
            color: #333;
        }

        /* TOTALS SECTION */
        .totals {
            margin-top: 5px;
        }
        .total-row {
            margin-bottom: 3px;
            font-size: 10pt;
        }
        .grand-total {
            font-size: 12pt;
            margin-top: 5px;
            padding-top: 5px;
        }

        /* FOOTER */
        .footer {
            margin-top: 15px;
            color: #333;
        }

        /* PRINT BUTTON */
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #2563eb;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            font-family: 'Inter', sans-serif;
        }
        .print-btn:hover { background: #1d4ed8; }

        @media print {
            body { background: none; }
            .receipt {
                width: 100%;
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            .no-print { display: none; }
            * { color: #000 !important; }
        }
    </style>
</head>
<body>

<button class="print-btn no-print" onclick="window.print()">🖨️ Print Receipt</button>

<div class="receipt">

    <div>
        <div class="store-name text-lg heavy">RHEYMA HARDWARE</div>
        <div class="text-sm">Anibongan, Maco</div>
        <div class="slip-type">ORDER SLIP</div>
    </div>

    <div class="info-row">
        Inv: {{ $sale->invoice_number }}
    </div>
    <div class="info-row">
        {{ $sale->sold_at->timezone('Asia/Manila')->format('m/d/y H:i') }}
    </div>
    <div class="info-row">
        Cashier: {{ $sale->user->name }}
    </div>


    <table class="items">
        @foreach($sale->saleItems as $item)
            <tr>
                <td>
                    <span class="item-name">{{ $item->product->name }}</span>
                    <div class="font-mono item-math">
                        {{ $item->quantity + 0 }}{{ $item->unit->abbreviation ?? '' }} x {{ number_format($item->unit_price, 2) }} = <span class="bold">{{ number_format($item->subtotal, 2) }}</span>
                    </div>
                </td>
            </tr>
        @endforeach
    </table>

    @php
        $subtotal = $sale->saleItems->sum('subtotal');
        $discount = $sale->discount ?? 0;
    @endphp

    <div class="totals">

        <div class="total-row">
            <span>Subtotal:</span>
            <span class="font-mono">{{ number_format($subtotal, 2) }}</span>
        </div>

        @if($discount > 0)
            <div class="total-row">
                <span>Discount:</span>
                <span class="font-mono">-{{ number_format($discount, 2) }}</span>
            </div>
        @endif

        <div class="total-row grand-total bold">
            <span>TOTAL:</span>
            <span class="font-mono">
            Php{{ number_format($subtotal - $discount, 2) }}
        </span>
        </div>

{{--        --}}{{-- Optional: show original total if discounted --}}
{{--        @if($discount > 0)--}}
{{--            <div class="total-row text-xs" style="opacity: 0.75;">--}}
{{--                <span>Orig:</span>--}}
{{--                <span class="font-mono">--}}
{{--                Php{{ number_format($subtotal, 2) }}--}}
{{--            </span>--}}
{{--            </div>--}}
{{--        @endif--}}

        <div class="total-row">
            <span>Cash:</span>
            <span class="font-mono">{{ number_format($sale->amount_paid, 2) }}</span>
        </div>

        <div class="total-row bold">
            <span>Change:</span>
            <span class="font-mono">Php{{ number_format($sale->change, 2) }}</span>
        </div>

    </div>


    <div class="footer">
        @if($sale->notes)
            <div style="margin: 8px auto; border: 1px solid #000; padding: 4px; display: inline-block;" class="text-xs">
                <strong>Note:</strong> {{ $sale->notes }}
            </div>
        @endif

        <div style="margin-top: 10px;" class="font-mono text-xs">
             GOD BLESS YOU
        </div>
    </div>

</div>

<script>
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    };

    window.onafterprint = function() {
        window.close();
    };
</script>

</body>
</html>
