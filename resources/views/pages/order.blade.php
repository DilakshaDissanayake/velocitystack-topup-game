@extends('layouts.site', ['title' => 'Order '.$product->name.' - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Checkout</div>
                    <h1>{{ $product->name }}</h1>
                    <p>{{ $game->name }} · {{ $product->amount_label }} · {{ $product->formatted_price }}</p>
                </div>
                <a class="pill" href="{{ route('games.show', $game->slug) }}">Change package</a>
            </div>

            <div class="flow-steps checkout-steps">
                <div class="flow-step done"><span>1</span><strong>Verified</strong></div>
                <div class="flow-step done"><span>2</span><strong>Package</strong></div>
                <div class="flow-step active"><span>3</span><strong>Payment</strong></div>
            </div>

            <div class="form-grid">
                <form class="form-panel" method="post" action="{{ route('orders.store', [$game->slug, $product->sku]) }}" data-validate-form>
                    @csrf
                    <input type="hidden" name="verification_token" value="{{ $verification['token'] }}">

                    <div class="alert success verify-badge" style="margin-bottom: 18px;">
                        <strong>{{ $verification['player_name'] ?? 'Verified account' }}</strong>
                        <p>Player ID: {{ $verification['player_id'] }}</p>
                    </div>

                    <div class="field is-valid">
                        <label for="player_id">Player ID / Username</label>
                        <input id="player_id" name="player_id" value="{{ old('player_id', $verification['player_id']) }}" readonly required>
                    </div>
                    <div class="field">
                        <label for="server">Server / Zone</label>
                        <input id="server" name="server" value="{{ old('server', $verification['server'] ?? $verification['region'] ?? '') }}" placeholder="Optional for some games">
                        @error('server')<p class="field-error has-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="customer_phone">WhatsApp / Phone</label>
                        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="07XXXXXXXX" minlength="8" maxlength="20" data-required-message="Enter a valid phone number." required>
                        @error('customer_phone')<p class="field-error has-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="field">
                        <label>Payment method</label>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="payhere" {{ old('payment_method', 'payhere') === 'payhere' ? 'checked' : '' }} required>
                                <span>
                                    <strong>PayHere</strong>
                                    <small>Card, bank & mobile wallets</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="wallet" {{ old('payment_method') === 'wallet' ? 'checked' : '' }}>
                                <span>
                                    <strong>LKR Wallet</strong>
                                    <small>Fast repeat orders</small>
                                </span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="usdt" {{ old('payment_method') === 'usdt' ? 'checked' : '' }}>
                                <span>
                                    <strong>USDT</strong>
                                    <small>Crypto wallet balance</small>
                                </span>
                            </label>
                        </div>
                        @error('payment_method')<p class="field-error has-error">{{ $message }}</p>@enderror
                    </div>

                    <button class="btn btn-wide" type="submit">Pay securely & deliver gems</button>
                </form>

                <aside class="form-panel">
                    <h3>Order summary</h3>
                    <div class="summary-list">
                        <div class="summary-item"><span>Game</span><strong>{{ $game->name }}</strong></div>
                        <div class="summary-item"><span>Package</span><strong>{{ $product->name }}</strong></div>
                        <div class="summary-item"><span>Amount</span><strong>{{ $product->amount_label }}</strong></div>
                        <div class="summary-item"><span>Player</span><strong>{{ $verification['player_name'] ?? $verification['player_id'] }}</strong></div>
                        <div class="summary-item"><span>Total</span><strong>{{ $product->formatted_price }}</strong></div>
                    </div>
                    <div class="notice">After payment succeeds, gems are sent automatically through the configured provider API.</div>
                </aside>
            </div>
        </div>
    </section>
@endsection
