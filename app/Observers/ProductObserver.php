<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\RagService;

class ProductObserver
{
    public function __construct(private RagService $rag) {}

    /** Product created or updated → refresh its chunk */
    public function saved(Product $product): void
    {
        $this->rag->indexProduct($product);
        // Summaries reference product stock, so refresh them too
        $this->rag->refreshSummaries();
    }

    /** Product soft-deleted → remove its chunk */
    public function deleted(Product $product): void
    {
        $this->rag->deleteProductChunk($product->id);
        $this->rag->refreshSummaries();
    }

    /** Product restored from trash */
    public function restored(Product $product): void
    {
        $this->rag->indexProduct($product);
        $this->rag->refreshSummaries();
    }
}
