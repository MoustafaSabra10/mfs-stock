<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->query('period', 'all');

        $orderQuery     = Order::query();
        $itemQuery      = OrderItem::query();

        switch ($period) {
            case 'today':
                $orderQuery->whereDate('sold_at', today());
                $itemQuery->whereHas('order', fn($q) => $q->whereDate('sold_at', today()));
                break;
            case 'week':
                $orderQuery->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]);
                $itemQuery->whereHas('order', fn($q) => $q->whereBetween('sold_at', [now()->startOfWeek(), now()->endOfWeek()]));
                break;
            case 'month':
                $orderQuery->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year);
                $itemQuery->whereHas('order', fn($q) => $q->whereMonth('sold_at', now()->month)->whereYear('sold_at', now()->year));
                break;
            case 'year':
                $orderQuery->whereYear('sold_at', now()->year);
                $itemQuery->whereHas('order', fn($q) => $q->whereYear('sold_at', now()->year));
                break;
        }

        $totalProfit  = (clone $orderQuery)->sum('profit');
        $totalRevenue = (clone $orderQuery)->sum('total_revenue');
        $totalPieces  = (clone $itemQuery)->sum('pieces_sold');

        $recentOrders = Order::with('items.product')
            ->latest('sold_at')
            ->take(10)
            ->get();

        $bestSellers = (clone $itemQuery)
            ->selectRaw('product_id, SUM(series_sold) as total_series, SUM(pieces_sold) as total_pieces, SUM(total_revenue) as total_revenue, SUM(profit) as total_profit')
            ->groupBy('product_id')
            ->orderByDesc('total_pieces')
            ->take(5)
            ->with('product')
            ->get();

        $lowStock = Product::whereColumn('stock_series', '<=', 'low_stock_threshold')->get();

        // Restock suggestions: low-stock products with their 30-day sales rate
        $restockSuggestions = Product::whereColumn('stock_series', '<=', 'low_stock_threshold')
            ->get()
            ->map(function ($product) {
                $soldLast30 = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', fn($q) => $q->where('sold_at', '>=', now()->subDays(30)))
                    ->sum('series_sold');

                $product->sold_last_30  = $soldLast30;
                $product->suggested_qty = max(10, $soldLast30 * 2);
                return $product;
            });

        $clientStats = (clone $orderQuery)
            ->selectRaw('client_name, SUM(profit) as total_profit, COUNT(*) as total_orders, SUM(total_revenue) as total_revenue')
            ->groupBy('client_name')
            ->orderByDesc('total_profit')
            ->get();

        return view('dashboard', compact(
            'totalProfit', 'totalRevenue', 'totalPieces',
            'recentOrders', 'bestSellers', 'lowStock',
            'restockSuggestions', 'clientStats', 'period'
        ));
    }
}
