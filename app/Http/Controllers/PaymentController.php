<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PayHereService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function redirect(Order $order, PayHereService $payHere): View|RedirectResponse
    {
        $order->load(['game', 'product']);

        if (! $payHere->isConfigured()) {
            return redirect()
                ->route('orders.status', $order->order_number)
                ->with('warning', 'PayHere is not configured yet. Use demo payment on the status page.');
        }

        $payHere->initiate($order);

        return view('pages.payhere-redirect', [
            'order' => $order,
            'checkoutUrl' => config('topup.payhere.checkout_url'),
            'fields' => $payHere->checkoutFields($order),
        ]);
    }

    public function webhook(Request $request, PayHereService $payHere)
    {
        $accepted = $payHere->handleWebhook($request->all());

        return response($accepted ? 'OK' : 'INVALID', $accepted ? 200 : 400);
    }

    public function returnUrl(Request $request): RedirectResponse
    {
        $orderNumber = $request->input('order_id');

        return redirect()->route('orders.status', $orderNumber ?: '');
    }

    public function demoPay(string $orderNumber, PayHereService $payHere): RedirectResponse
    {
        abort_unless(app()->environment(['local', 'testing']), 404);

        $order = Order::query()->where('order_number', $orderNumber)->firstOrFail();

        abort_unless($order->status === 'pending_payment', 422);

        $payHere->initiate($order);
        $payHere->markPaid($order, ['payment_id' => 'DEMO-'.now()->timestamp]);

        return redirect()
            ->route('orders.status', $order->order_number)
            ->with('success', 'Demo payment completed. Gems are being delivered.');
    }
}
