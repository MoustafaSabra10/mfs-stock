<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RagChunk;
use App\Models\RestockLog;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RagService
{
    private string $apiKey;
    private string $embedModel;

    public function __construct()
    {
        $this->apiKey     = config('services.gemini.key', '');
        $this->embedModel = config('services.gemini.embed_model', 'gemini-embedding-001');
    }

    // ── Public indexing methods ───────────────────────────────────────────────

    public function indexProduct(Product $p): void
    {
        $content = "Product: {$p->name} (ref: {$p->reference_code}). "
            . "Sizes: {$p->sizes}. "
            . "Stock: {$p->stock_series} series = {$p->total_pieces} total pieces. "
            . "Cost \${$p->cost_per_piece}/pc, sell \${$p->sell_per_piece}/pc, "
            . "profit \${$p->profitPerPiece}/pc.";

        $this->upsertChunk('product', $p->id, $content);
    }

    public function deleteProductChunk(int $productId): void
    {
        RagChunk::where('chunk_type', 'product')->where('source_id', $productId)->delete();
    }

    public function indexOrder(Order $o): void
    {
        $o->loadMissing('items.product');

        $items = $o->items->map(fn($i) =>
            "{$i->series_sold} series of " . ($i->product?->name ?? 'deleted product')
        )->join(', ');

        $content = "Order on {$o->sold_at->format('d M Y')} for client {$o->client_name}. "
            . "Items: {$items}. "
            . "Revenue: \$" . number_format($o->total_revenue, 2) . ". "
            . "Profit: \$"  . number_format($o->profit, 2) . ".";

        $this->upsertChunk('order', $o->id, $content);
    }

    public function deleteOrderChunk(int $orderId): void
    {
        RagChunk::where('chunk_type', 'order')->where('source_id', $orderId)->delete();
    }

    public function indexClient(string $clientName): void
    {
        $c = Order::where('client_name', $clientName)
            ->selectRaw('client_name,
                COUNT(*)              as order_count,
                SUM(total_revenue)    as revenue,
                SUM(profit)           as profit,
                MAX(sold_at)          as last_order')
            ->groupBy('client_name')
            ->first();

        if (!$c) return;

        $content = "Client: {$c->client_name}. "
            . "Total orders: {$c->order_count}. "
            . "Total revenue: \$" . number_format($c->revenue, 2) . ". "
            . "Total profit: \$"  . number_format($c->profit, 2) . ". "
            . "Last order: "      . \Carbon\Carbon::parse($c->last_order)->format('d M Y') . ".";

        // client chunks have no source_id — match by content prefix
        RagChunk::where('chunk_type', 'client')
            ->where('content', 'like', "Client: {$clientName}.%")
            ->delete();

        $this->upsertChunk('client', null, $content);
    }

    /**
     * Rebuild all summary chunks (financial totals + product performance +
     * low stock + pending restocks). Called after any order change.
     */
    public function refreshSummaries(): void
    {
        RagChunk::where('chunk_type', 'summary')->delete();

        $shopName  = Setting::get('shop_name', 'MFS');
        $lbpRate   = Setting::get('lbp_rate', 89500);
        $lowThresh = (int) Setting::get('low_stock_alert', 5);

        // Financial totals
        $all   = Order::selectRaw('COUNT(*) as cnt, SUM(total_revenue) as rev, SUM(profit) as prof')->first();
        $month = Order::where('sold_at', '>=', now()->startOfMonth())
                      ->selectRaw('COUNT(*) as cnt, SUM(total_revenue) as rev, SUM(profit) as prof')->first();
        $week  = Order::where('sold_at', '>=', now()->startOfWeek())
                      ->selectRaw('COUNT(*) as cnt, SUM(total_revenue) as rev, SUM(profit) as prof')->first();

        $this->upsertChunk('summary', null,
            "Financial summary for {$shopName} as of " . now()->format('d M Y') . ". "
            . "This month: {$month->cnt} orders, revenue \$" . number_format($month->rev, 2)
            . ", profit \$" . number_format($month->prof, 2) . ". "
            . "This week: {$week->cnt} orders, revenue \$" . number_format($week->rev, 2)
            . ", profit \$" . number_format($week->prof, 2) . ". "
            . "All time: {$all->cnt} orders, revenue \$" . number_format($all->rev, 2)
            . ", profit \$" . number_format($all->prof, 2) . ". "
            . "Exchange rate: 1 USD = " . number_format($lbpRate) . " LBP."
        );

        // Product performance (best sellers)
        $performance = DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->select(
                'products.name',
                'products.reference_code',
                DB::raw('SUM(order_items.series_sold)   as total_series'),
                DB::raw('SUM(order_items.pieces_sold)   as total_pieces'),
                DB::raw('SUM(order_items.total_revenue) as total_revenue'),
                DB::raw('SUM(order_items.profit)        as total_profit')
            )
            ->groupBy('products.id', 'products.name', 'products.reference_code')
            ->orderByDesc('total_revenue')
            ->get();

        if ($performance->isNotEmpty()) {
            $lines = $performance->map(fn($p) =>
                "{$p->name} (ref: {$p->reference_code}): "
                . "{$p->total_series} series sold, "
                . "\$" . number_format($p->total_revenue, 2) . " revenue, "
                . "\$" . number_format($p->total_profit,  2) . " profit"
            )->join('; ');

            $this->upsertChunk('summary', null,
                "Product sales performance (all time, ranked by revenue): {$lines}."
            );
        }

        // Low stock alert
        $lowProducts = Product::whereNull('deleted_at')->where('stock_series', '<=', $lowThresh)->get();
        if ($lowProducts->isNotEmpty()) {
            $lines = $lowProducts->map(fn($p) => "{$p->name}: {$p->stock_series} series remaining")->join('; ');
            $this->upsertChunk('summary', null, "Low stock alert: {$lines}.");
        }

        // Pending restocks
        $restocks = RestockLog::with('product')->where('arrived', false)->get();
        if ($restocks->isNotEmpty()) {
            $lines = $restocks->map(fn($r) =>
                ($r->product?->name ?? 'unknown') . " — {$r->series_added} series ordered on "
                . $r->restocked_at->format('d M Y')
            )->join('; ');
            $this->upsertChunk('summary', null, "Pending restock orders: {$lines}.");
        }
    }

    // ── Core helpers ──────────────────────────────────────────────────────────

    private function upsertChunk(string $type, ?int $sourceId, string $content): void
    {
        $vec = $this->embed($content);

        if ($sourceId !== null) {
            RagChunk::updateOrCreate(
                ['chunk_type' => $type, 'source_id' => $sourceId],
                ['content' => $content, 'embedding' => $vec ? json_encode($vec) : null]
            );
        } else {
            // Summary/client chunks with no source_id: just create fresh
            RagChunk::create([
                'chunk_type' => $type,
                'source_id'  => null,
                'content'    => $content,
                'embedding'  => $vec ? json_encode($vec) : null,
            ]);
        }
    }

    public function embed(string $text): ?array
    {
        if (!$this->apiKey) return null;

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->embedModel}:embedContent";

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                $response = Http::withHeaders([
                        'Content-Type'   => 'application/json',
                        'x-goog-api-key' => $this->apiKey,
                    ])
                    ->withoutVerifying()
                    ->timeout(30)
                    ->post($url, ['content' => ['parts' => [['text' => $text]]]]);

                if ($response->ok()) {
                    return $response->json('embedding.values');
                }

                if ($response->status() === 429) {
                    sleep($attempt * 5);
                    continue;
                }

                Log::warning('RAG embed failed', [
                    'status' => $response->status(),
                    'error'  => $response->json('error.message'),
                ]);
                return null;

            } catch (\Exception $e) {
                Log::warning('RAG embed exception: ' . $e->getMessage());
            }
        }

        return null;
    }
}
