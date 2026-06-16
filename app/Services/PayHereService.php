<?php

namespace App\Services;

use App\Jobs\ProcessTopUpJob;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayHereService
{
    public function isConfigured(): bool
    {
        return filled(config('topup.payhere.merchant_id'))
            && filled(config('topup.payhere.merchant_secret'));
    }

    public function checkoutFields(Order $order): array
    {
        $merchantId = config('topup.payhere.merchant_id');
        $amount = number_format((float) $order->amount_lkr, 2, '.', '');
        $currency = 'LKR';
        $orderId = $order->order_number;
        $hash = $this->checkoutHash($merchantId, $orderId, $amount, $currency);

        return [
            'merchant_id' => $merchantId,
            'return_url' => route('payments.return'),
            'cancel_url' => route('orders.status', $order->order_number),
            'notify_url' => route('payments.webhook'),
            'order_id' => $orderId,
            'items' => $order->product->name.' - '.$order->game->name,
            'currency' => $currency,
            'amount' => $amount,
            'first_name' => 'GemTopUp',
            'last_name' => 'Customer',
            'email' => 'customer@gemtopup.local',
            'phone' => $order->customer_phone,
            'address' => 'Colombo',
            'city' => 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash,
        ];
    }

    public function initiate(Order $order): Payment
    {
        return Payment::query()->create([
            'order_id' => $order->id,
            'gateway' => 'payhere',
            'amount' => $order->amount_lkr,
            'currency' => 'LKR',
            'status' => 'pending',
        ]);
    }

    public function handleWebhook(array $payload): bool
    {
        if (! $this->verifyWebhook($payload)) {
            Log::warning('PayHere webhook hash mismatch', ['order_id' => $payload['order_id'] ?? null]);

            return false;
        }

        $order = Order::query()
            ->where('order_number', $payload['order_id'] ?? '')
            ->first();

        if (! $order) {
            return false;
        }

        $statusCode = (int) ($payload['status_code'] ?? 0);

        if ($statusCode !== 2) {
            $order->update([
                'status' => 'payment_failed',
                'failure_reason' => $payload['status_message'] ?? 'Payment was not completed.',
            ]);

            Payment::query()
                ->where('order_id', $order->id)
                ->latest()
                ->first()
                ?->update([
                    'status' => 'failed',
                    'gateway_ref' => $payload['payment_id'] ?? null,
                    'payload' => $payload,
                ]);

            return true;
        }

        return $this->markPaid($order, $payload);
    }

    public function markPaid(Order $order, array $payload = []): bool
    {
        if ($order->status === 'completed' || $order->status === 'processing') {
            return true;
        }

        if ($order->paid_at) {
            return true;
        }

        DB::transaction(function () use ($order, $payload) {
            $order->update([
                'status' => 'paid',
                'paid_at' => now(),
                'payment_ref' => $payload['payment_id'] ?? ('DEMO-'.$order->order_number),
            ]);

            Payment::query()
                ->where('order_id', $order->id)
                ->latest()
                ->first()
                ?->update([
                    'status' => 'paid',
                    'gateway_ref' => $payload['payment_id'] ?? null,
                    'payload' => $payload ?: null,
                ]);
        });

        if (app()->environment(['local', 'testing'])) {
            ProcessTopUpJob::dispatchSync($order->id);
        } else {
            ProcessTopUpJob::dispatch($order->id);
        }

        return true;
    }

    private function checkoutHash(string $merchantId, string $orderId, string $amount, string $currency): string
    {
        $secretHash = strtoupper(md5(config('topup.payhere.merchant_secret')));

        return strtoupper(md5($merchantId.$orderId.$amount.$currency.$secretHash));
    }

    private function verifyWebhook(array $payload): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $localHash = strtoupper(md5(
            ($payload['merchant_id'] ?? '').
            ($payload['order_id'] ?? '').
            ($payload['payhere_amount'] ?? '').
            ($payload['payhere_currency'] ?? '').
            ($payload['status_code'] ?? '').
            strtoupper(md5(config('topup.payhere.merchant_secret')))
        ));

        return hash_equals($localHash, strtoupper($payload['md5sig'] ?? ''));
    }
}
