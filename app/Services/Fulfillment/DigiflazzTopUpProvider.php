<?php

namespace App\Services\Fulfillment;

use App\Contracts\TopUpProvider;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DigiflazzTopUpProvider implements TopUpProvider
{
    public function deliver(Order $order): array
    {
        $config = config('topup.verification.providers.digiflazz');

        if (empty($config['username']) || empty($config['api_key'])) {
            return [
                'success' => false,
                'message' => 'Top-up provider is not configured.',
            ];
        }

        $refId = 'order-'.$order->order_number;

        try {
            $response = Http::timeout(30)->post(rtrim($config['base_url'], '/').'/transaction', [
                'username' => $config['username'],
                'buyer_sku_code' => $order->product->sku,
                'customer_no' => $order->player_id,
                'ref_id' => $refId,
                'sign' => md5($config['username'].$config['api_key'].$refId),
            ]);

            if (! $response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Provider request failed.',
                ];
            }

            $payload = $response->json();
            $success = (bool) data_get($payload, 'data.status', false);

            return [
                'success' => $success,
                'reference' => data_get($payload, 'data.ref_id', $refId),
                'message' => data_get($payload, 'data.message', $success ? 'Delivered.' : 'Delivery failed.'),
            ];
        } catch (\Throwable $exception) {
            Log::error('Digiflazz top-up failed', [
                'order' => $order->order_number,
                'error' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Provider timeout. Order queued for manual retry.',
            ];
        }
    }
}
