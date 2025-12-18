<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $sale->invoice_number }}</title>
    <style>
        @media print {
            @page {
                width: 58mm;
                margin: 0;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: inherit;
            width: 58mm;
            padding: 5mm;
            font-size: 12pt;
            line-height: 1.4;
        }

        .receipt {
            width: 100%;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: normal;
        }

        .store-name {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .store-info {
            font-size: 10pt;
            margin-bottom: 1px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        .section {
            margin: 5px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }
        .row1 {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
            font-size: 10pt;
        }

        .item-row {
            margin: 3px 0;
        }

        .item-name {
            font-weight: normal;
        }

        .item-details {
            display: flex;
            justify-content: space-between;
            font-size: 11pt;
        }

        .total-section {
            margin-top: 5px;
            font-size: 12pt;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .grand-total {
            font-size: 14pt;
            font-weight: normal;
            margin-top: 3px;
        }

        .footer {
            margin-top: 8px;
            font-size: 10pt;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }

        .print-button {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
<button class="print-button no-print" onclick="window.print()">🖨️ Print Receipt</button>

<div class="receipt">
    <!-- Store Header -->
    <div class="center">
        <div class="store-name">RHEYMA HARDWARE</div>
        <div class="store-info">Tagum City</div>
        <div class="store-info">ORDER SLIP</div>
        <div class="store-info">#09123456789</div>
    </div>

    <div class="divider"></div>

    <!-- Receipt Info -->
    <div class="section">
        <div class="row1">
            <span>Invoice #:</span>
            <span class="">{{ $sale->invoice_number }}</span>
        </div>
        <div class="row">
            <span>Date:</span>
            <span>{{ $sale->sold_at->format('m/d/y h:i A') }}</span>
        </div>
        @if($sale->customer)
            <div class="row">
                <span>Customer:</span>
                <span>{{ $sale->customer->name }}</span>
            </div>
        @endif
        <div class="row">
            <span>Cashier:</span>
            <span>{{ $sale->user->name }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Items -->
    <div class="section">
        @foreach($sale->saleItems as $item)
            <div class="item-row">
                <div class="item-name">{{ $item->product->name }}</div>
                <div class="item-details">
                    <span>{{ number_format($item->quantity, 2) }} {{ $item->unit->abbreviation ?? '' }} x ₱{{ number_format($item->unit_price, 2) }}</span>
                    <span>Subtotal: ₱{{ number_format($item->subtotal, 2) }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="divider"></div>

    <!-- Totals -->
    <div class="total-section">
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>₱{{ number_format($sale->total, 2) }}</span>
        </div>
        <div class="total-row">
            <span>Payment ({{ $sale->payment_method }}):</span>
            <span>₱{{ number_format($sale->amount_paid, 2) }}</span>
        </div>
        <div class="total-row bold">
            <span>CHANGE:</span>
            <span>₱{{ number_format($sale->change, 2) }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Footer -->
    <div class="center footer">
        <div>Thank you for your purchase!</div>
        <div style="margin-top: 3px;">Please come again</div>
        @if($sale->notes)
            <div style="margin-top: 5px; font-size: 9pt;">
                Note: {{ $sale->notes }}
            </div>
        @endif
    </div>

    <div class="center" style="margin-top: 10px; font-size: 10pt;">
        <div class="bold">God Bless You!</div>
    </div>
</div>

<script>
    // Auto-print when page loads
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    };

    // Close window after printing
    window.onafterprint = function() {
        window.close();
    };
</script>
</body>
</html>
