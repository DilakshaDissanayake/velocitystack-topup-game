@extends('layouts.site', ['title' => 'Wallet - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Wallet</div>
                    <h1>Top up balance</h1>
                    <p>Add LKR balance for faster repeat orders. This screen is ready for PayHere checkout wiring.</p>
                </div>
            </div>
            <div class="form-grid">
                <form class="form-panel">
                    <div class="field">
                        <label for="amount">Amount</label>
                        <select id="amount">
                            @foreach ($amounts as $amount)
                                <option value="{{ $amount }}">LKR {{ number_format($amount) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input id="phone" placeholder="07XXXXXXXX">
                    </div>
                    <button class="btn" type="button">Continue to PayHere</button>
                </form>
                <aside class="form-panel">
                    <h3>Balance paths</h3>
                    <p>LKR wallet is the primary local checkout path. USDT can be added as a separate ledger balance when crypto payments are enabled.</p>
                    <div class="notice">No payment is charged from this demo screen.</div>
                </aside>
            </div>
        </div>
    </section>
@endsection
