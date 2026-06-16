<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\TopUpService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessTopUpJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $orderId) {}

    public function handle(TopUpService $topUpService): void
    {
        $order = Order::query()->find($this->orderId);

        if (! $order || ! in_array($order->status, ['paid', 'processing', 'failed'], true)) {
            return;
        }

        $result = $topUpService->deliver($order);

        Log::info('Top-up job finished', [
            'order' => $order->order_number,
            'success' => $result['success'] ?? false,
            'message' => $result['message'] ?? null,
        ]);
    }
}
