<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * List all orders. If ?client= is set, filter to that client.
     */
    public function index(Request $request)
    {
        $clientFilter = $request->query('client');

        $query = Order::with('items.product')->latest('sold_at');

        if ($clientFilter) {
            $query->where('client_name', $clientFilter);
        }

        $orders = $query->get();

        // All distinct client names for the search suggestions
        $clients = Order::select('client_name')
            ->distinct()
            ->orderBy('client_name')
            ->pluck('client_name');

        return view('orders.index', compact('orders', 'clients', 'clientFilter'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        $productsJson = $products->map(fn($p) => [
            'id'                => $p->id,
            'name'              => $p->name,
            'sizes'             => $p->sizes,
            'pieces_per_series' => $p->pieces_per_series,
            'cost_per_piece'    => (float) $p->cost_per_piece,
            'sell_per_piece'    => (float) $p->sell_per_piece,
            'stock_series'      => $p->stock_series,
        ])->toJson();

        return view('orders.create', compact('products', 'productsJson'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name'               => 'required|string|max:255',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|exists:products,id',
            'items.*.series_sold'       => 'required|integer|min:1',
            'items.*.sell_per_piece'    => 'required|numeric|min:0',
        ]);

        $clientName = $request->client_name;
        $items      = $request->items;

        // --- Stock check for all items before saving anything ---
        $errors = [];
        $productCache = [];

        foreach ($items as $i => $item) {
            $product = Product::find($item['product_id']);
            $productCache[$item['product_id']] = $product;

            if ($product->stock_series < $item['series_sold']) {
                $errors["items.{$i}.series_sold"] =
                    'Not enough stock for "' . $product->name . '". Only ' . $product->stock_series . ' series available.';
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // --- Create order and items in a transaction ---
        DB::transaction(function () use ($clientName, $items, $productCache) {
            $orderRevenue = 0;
            $orderCost    = 0;
            $orderProfit  = 0;

            $order = Order::create([
                'client_name'   => $clientName,
                'total_revenue' => 0,
                'total_cost'    => 0,
                'profit'        => 0,
                'sold_at'       => now(),
            ]);

            foreach ($items as $item) {
                $product       = $productCache[$item['product_id']];
                $seriesSold    = (int) $item['series_sold'];
                $sellPerPiece  = round((float) $item['sell_per_piece'], 2);
                $piecesSold    = $seriesSold * $product->pieces_per_series;
                $revenue       = round($sellPerPiece * $piecesSold, 2);
                $cost          = round($product->cost_per_piece * $piecesSold, 2);
                $profit        = round($revenue - $cost, 2);

                $order->items()->create([
                    'product_id'     => $product->id,
                    'series_sold'    => $seriesSold,
                    'pieces_sold'    => $piecesSold,
                    'sell_per_piece' => $sellPerPiece,
                    'total_revenue'  => $revenue,
                    'total_cost'     => $cost,
                    'profit'         => $profit,
                ]);

                // Decrement stock
                $product->decrement('stock_series', $seriesSold);

                $orderRevenue += $revenue;
                $orderCost    += $cost;
                $orderProfit  += $profit;
            }

            // Update order totals
            $order->update([
                'total_revenue' => round($orderRevenue, 2),
                'total_cost'    => round($orderCost, 2),
                'profit'        => round($orderProfit, 2),
            ]);
        });

        return redirect()->route('orders.index')
            ->with('success', "Order recorded for {$clientName}.");
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        $order->load('items.product');
        $shopName = \App\Models\Setting::get('shop_name', 'Baby Wholesale');
        return view('orders.invoice', compact('order', 'shopName'));
    }

    public function destroy(Order $order)
    {
        $clientName = $order->client_name;

        DB::transaction(function () use ($order) {
            // Restore stock for each item
            foreach ($order->items as $item) {
                $item->product->increment('stock_series', $item->series_sold);
            }
            // Delete items then order
            $order->items()->delete();
            $order->delete();
        });

        return redirect()->route('clients.show', urlencode($clientName))
            ->with('success', "Order #" . $order->id . " deleted and stock restored.");
    }
}
