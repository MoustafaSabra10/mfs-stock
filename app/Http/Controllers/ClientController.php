<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Order::selectRaw('client_name,
            COUNT(*) as total_orders,
            SUM(total_revenue) as total_revenue,
            SUM(total_cost) as total_cost,
            SUM(profit) as total_profit,
            MAX(sold_at) as last_order_at')
            ->groupBy('client_name')
            ->orderByDesc('total_revenue')
            ->get();

        return view('clients.index', compact('clients'));
    }

    public function show(string $name)
    {
        $orders = Order::with('items.product')
            ->where('client_name', $name)
            ->latest('sold_at')
            ->get();

        if ($orders->isEmpty()) {
            abort(404);
        }

        // Top products for this client
        $topProducts = OrderItem::selectRaw('product_id,
            SUM(series_sold) as total_series,
            SUM(pieces_sold) as total_pieces,
            SUM(total_revenue) as total_revenue')
            ->whereIn('order_id', $orders->pluck('id'))
            ->groupBy('product_id')
            ->orderByDesc('total_pieces')
            ->with('product')
            ->get();

        $stats = [
            'total_orders'  => $orders->count(),
            'total_revenue' => $orders->sum('total_revenue'),
            'total_profit'  => $orders->sum('profit'),
            'total_pieces'  => $orders->sum(fn($o) => $o->items->sum('pieces_sold')),
            'last_order'    => $orders->first()->sold_at,
        ];

        $clientName = $name;
        return view('clients.show', compact('orders', 'topProducts', 'stats', 'clientName'));
    }
}
