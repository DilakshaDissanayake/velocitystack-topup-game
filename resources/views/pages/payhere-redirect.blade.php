@extends('layouts.site', ['title' => 'Pay with PayHere - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container" style="max-width: 640px;">
            <div class="form-panel" style="text-align: center;">
                <div class="eyebrow">Redirecting to PayHere</div>
                <h1>Secure payment</h1>
                <p>Order {{ $order->order_number }} · {{ $order->formatted_amount }}</p>
                <div class="notice" style="margin: 18px 0;">Please wait while we open PayHere checkout...</div>
                <div class="loader" aria-hidden="true"></div>
            </div>
        </div>
    </section>

    <form id="payhere-form" method="post" action="{{ $checkoutUrl }}">
        @foreach ($fields as $name => $value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach
    </form>

    <script>
        document.getElementById('payhere-form').submit();
    </script>
@endsection
