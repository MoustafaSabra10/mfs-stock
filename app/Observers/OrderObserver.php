<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\RagService;

class OrderObserver
{
    public function __construct(private RagService $rag) {}

    /** Order created or updated → refresh its chunk + all summaries */
    public function saved(Order $order): void
    {
        $this->rag->indexOrder($order);
        $this->rag->indexClient($order->client_name);
        $this->rag->refreshSummaries();
    }

    /** Order deleted → remove its chunk + refresh summaries */
    public function deleted(Order $order): void
    {
        $this->rag->deleteOrderChunk($order->id);
        $this->rag->refreshSummaries();
    }
}
