<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Models\RagChunk;
use App\Services\RagService;
use Illuminate\Console\Command;

class RagIndex extends Command
{
    protected $signature   = 'rag:index {--fresh : Wipe all chunks and re-index from scratch}
                                        {--retry : Re-embed chunks that are missing their vector}';
    protected $description = 'Build or repair the RAG vector index';

    public function __construct(private RagService $rag)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!config('services.gemini.key')) {
            $this->error('GEMINI_API_KEY not set in .env');
            return self::FAILURE;
        }

        if ($this->option('retry')) {
            return $this->retryFailed();
        }

        if ($this->option('fresh') || RagChunk::count() === 0) {
            $this->info('🗑  Clearing old chunks...');
            RagChunk::truncate();
        }

        $this->indexProducts();
        $this->indexClients();
        $this->indexOrders();

        $this->info('📊  Indexing business summaries...');
        $this->rag->refreshSummaries();
        $this->line('  Done.');

        $this->printSummary();
        return self::SUCCESS;
    }

    // ── Retry missing embeddings ──────────────────────────────────────────────
    private function retryFailed(): int
    {
        $failed = RagChunk::whereNull('embedding')->get();

        if ($failed->isEmpty()) {
            $this->info('✅  Nothing to retry — all chunks have embeddings.');
            return self::SUCCESS;
        }

        $this->info("🔄  Re-embedding {$failed->count()} chunk(s)...");
        $ok = 0;

        foreach ($failed as $i => $chunk) {
            $num     = $i + 1;
            $total   = $failed->count();
            $preview = mb_substr($chunk->content, 0, 60) . '…';
            $this->line("  [{$num}/{$total}] {$chunk->chunk_type} — {$preview}");

            $vec = $this->rag->embed($chunk->content);
            if ($vec) {
                $chunk->update(['embedding' => json_encode($vec)]);
                $this->info('    ✅  OK');
                $ok++;
            } else {
                $this->warn('    ❌  Failed');
            }

            if ($num < $total) sleep(3);
        }

        $this->newLine();
        $this->info("✅  {$ok}/{$failed->count()} re-embedded.");
        return self::SUCCESS;
    }

    // ── Products ──────────────────────────────────────────────────────────────
    private function indexProducts(): void
    {
        $products = Product::whereNull('deleted_at')->get();
        $this->info("📦  Indexing {$products->count()} products...");
        $bar = $this->output->createProgressBar($products->count());

        foreach ($products as $p) {
            if (!RagChunk::where('chunk_type', 'product')->where('source_id', $p->id)->exists()) {
                $this->rag->indexProduct($p);
            }
            $bar->advance();
            sleep(2);
        }
        $bar->finish();
        $this->newLine();
    }

    // ── Clients ───────────────────────────────────────────────────────────────
    private function indexClients(): void
    {
        RagChunk::where('chunk_type', 'client')->delete();

        $names = Order::distinct()->pluck('client_name');
        $this->info("👥  Indexing {$names->count()} clients...");
        $bar = $this->output->createProgressBar($names->count());

        foreach ($names as $name) {
            $this->rag->indexClient($name);
            $bar->advance();
            sleep(2);
        }
        $bar->finish();
        $this->newLine();
    }

    // ── Orders (last 60) ──────────────────────────────────────────────────────
    private function indexOrders(): void
    {
        $orders = Order::with('items.product')->latest('sold_at')->limit(60)->get();
        $this->info("🧾  Indexing {$orders->count()} recent orders...");
        $bar = $this->output->createProgressBar($orders->count());

        foreach ($orders as $o) {
            if (!RagChunk::where('chunk_type', 'order')->where('source_id', $o->id)->exists()) {
                $this->rag->indexOrder($o);
            }
            $bar->advance();
            sleep(2);
        }
        $bar->finish();
        $this->newLine();
    }

    // ── Summary ───────────────────────────────────────────────────────────────
    private function printSummary(): void
    {
        $total   = RagChunk::count();
        $withVec = RagChunk::whereNotNull('embedding')->count();
        $noVec   = $total - $withVec;

        $this->newLine();
        $this->info("✅  Done — {$withVec}/{$total} chunks embedded.");
        if ($noVec > 0) {
            $this->warn("⚠️   {$noVec} missing. Run `php artisan rag:index --retry`.");
        }
    }
}
