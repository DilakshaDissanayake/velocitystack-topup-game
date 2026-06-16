<?php

namespace App\Services;

use App\Contracts\TopUpProvider;
use App\Models\Order;
use App\Services\Fulfillment\DigiflazzTopUpProvider;
use App\Services\Fulfillment\MockTopUpProvider;

class TopUpService
{
    public function deliver(Order $order): array
    {
        if ($order->status === 'completed') {
            return [
                'success' => true,
                'reference' => $order->payment_ref,
                'message' => 'Order already completed.',
            ];
        }

        $order->update(['status' => 'processing']);

        $result = $this->provider()->deliver($order->loadMissing(['game', 'product']));

        if ($result['success'] ?? false) {
            $order->update([
                'status' => 'completed',
                'fulfilled_at' => now(),
                'payment_ref' => $result['reference'] ?? $order->payment_ref,
                'failure_reason' => null,
            ]);
        } else {
            $order->update([
                'status' => 'failed',
                'failure_reason' => $result['message'] ?? 'Delivery failed.',
            ]);
        }

        return $result;
    }

    private function provider(): TopUpProvider
    {
        return match (config('topup.fulfillment.driver')) {
            'digiflazz' => app(DigiflazzTopUpProvider::class),
            default => app(MockTopUpProvider::class),
        };
    }
}
