@extends('layouts.site', ['title' => 'Order '.$order->order_number.' Status - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Order status</div>
                    <h1>{{ $order->order_number }}</h1>
                    <p id="status-label">{{ $order->status_label }} · created {{ $order->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <a class="btn" href="{{ route('home') }}#games">New order</a>
            </div>

            @if (session('success'))
                <div class="alert success" style="margin-bottom: 18px;">{{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="alert" style="margin-bottom: 18px;">{{ session('warning') }}</div>
            @endif

            <div class="form-grid">
                <div class="table-panel">
                    <table>
                        <tbody>
                            <tr><th>Game</th><td>{{ $order->game->name }}</td></tr>
                            <tr><th>Package</th><td>{{ $order->product->name }}</td></tr>
                            <tr><th>Price</th><td>{{ $order->formatted_amount }}</td></tr>
                            <tr><th>Player ID</th><td>{{ $order->player_id }}</td></tr>
                            <tr><th>Player name</th><td>{{ $order->player_name ?: '—' }}</td></tr>
                            <tr><th>Server</th><td>{{ $order->server }}</td></tr>
                            <tr><th>Payment</th><td>{{ strtoupper($order->payment_method) }}</td></tr>
                            <tr><th>Reference</th><td id="payment-ref">{{ $order->payment_ref ?: '—' }}</td></tr>
                        </tbody>
                    </table>

                    @if ($order->status === 'pending_payment')
                        <div style="margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap;">
                            @if ($payHereConfigured)
                                <a class="btn" href="{{ route('payments.checkout', $order->order_number) }}">Continue to PayHere</a>
                            @endif
                            @if (app()->environment(['local', 'testing']))
                                <form method="post" action="{{ route('payments.demo', $order->order_number) }}">
                                    @csrf
                                    <button class="pill" type="submit">Simulate payment (demo)</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>

                <aside class="form-panel step-list" id="fulfillment-steps">
                    @php
                        $steps = [
                            1 => 'Payment confirmed',
                            2 => 'Order marked as paid',
                            3 => 'Gems sent to game account',
                            4 => 'Order completed',
                        ];
                        $current = $order->progress_step;
                    @endphp
                    @foreach ($steps as $number => $label)
                        <p class="step-item {{ $number < $current ? 'done' : ($number === $current ? 'active' : '') }}" data-step="{{ $number }}">
                            {{ $label }}
                        </p>
                    @endforeach
                    <div class="notice" id="failure-notice" style="{{ $order->failure_reason ? '' : 'display:none' }}">
                        {{ $order->failure_reason }}
                    </div>
                    <div class="notice">Keep this order ID for WhatsApp support.</div>
                </aside>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const orderNumber = @json($order->order_number);
            const statusLabel = document.getElementById('status-label');
            const paymentRef = document.getElementById('payment-ref');
            const failureNotice = document.getElementById('failure-notice');
            const stepItems = document.querySelectorAll('.step-item');
            const finalStates = ['completed', 'failed', 'payment_failed'];

            const updateSteps = (step) => {
                stepItems.forEach((item) => {
                    const n = Number(item.dataset.step);
                    item.classList.toggle('done', n < step);
                    item.classList.toggle('active', n === step);
                });
            };

            const poll = async () => {
                try {
                    const response = await fetch(`/order/${orderNumber}/status.json`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const data = await response.json();

                    statusLabel.textContent = `${data.status_label} · live update`;
                    updateSteps(data.progress_step);

                    if (data.payment_ref) {
                        paymentRef.textContent = data.payment_ref;
                    }

                    if (data.failure_reason) {
                        failureNotice.style.display = '';
                        failureNotice.textContent = data.failure_reason;
                    }

                    if (!finalStates.includes(data.status)) {
                        setTimeout(poll, 4000);
                    }
                } catch (error) {
                    setTimeout(poll, 6000);
                }
            };

            if (!finalStates.includes(@json($order->status))) {
                setTimeout(poll, 4000);
            }
        });
    </script>
@endsection
