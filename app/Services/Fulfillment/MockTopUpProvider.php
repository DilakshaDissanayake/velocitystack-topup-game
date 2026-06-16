<?php

namespace App\Services\Fulfillment;

use App\Contracts\TopUpProvider;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class MockTopUpProvider implements TopUpProvider
{
    public function deliver(Order $order): array
    {
        Log::info('Mock top-up delivered', [
            'order' => $order->order_number,
            'player_id' => $order->player_id,
            'sku' => $order->product?->sku,
        ]);

        return [
            'success' => true,
            'reference' => 'MOCK-'.strtoupper(substr(md5($order->order_number), 0, 10)),
            'message' => 'Top-up delivered successfully.',
        ];
    }
}
