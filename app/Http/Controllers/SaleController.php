<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->latest('sold_at')->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'client_name'  => 'required|string|max:255',
            'series_sold'  => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Check stock
        if ($product->stock_series < $validated['series_sold']) {
            return back()
                ->withErrors(['series_sold' => 'Not enough stock. Only ' . $product->stock_series . ' series (pack(s)) available.'])
                ->withInput();
        }

        $seriesSold  = $validated['series_sold'];
        $piecesSold  = $seriesSold * $product->pieces_per_series;
        $revenue     = $product->sell_per_piece * $piecesSold;
        $cost        = $product->cost_per_piece * $piecesSold;
        $profit      = $revenue - $cost;

        Sale::create([
            'product_id'    => $product->id,
            'client_name'   => $validated['client_name'],
            'series_sold'   => $seriesSold,
            'pieces_sold'   => $piecesSold,
            'total_revenue' => $revenue,
            'total_cost'    => $cost,
            'profit'        => $profit,
            'sold_at'       => now(),
        ]);

        // Decrement stock by series sold
        $product->decrement('stock_series', $seriesSold);

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded. ' . $piecesSold . ' pieces sold. Profit: $' . number_format($profit, 2));
    }
}
