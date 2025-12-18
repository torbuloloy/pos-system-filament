<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Sale $sale)
    {
        $sale->load(['saleItems.product', 'saleItems.unit', 'customer', 'user']);

        return view('receipts.thermal', compact('sale'));
    }
}
