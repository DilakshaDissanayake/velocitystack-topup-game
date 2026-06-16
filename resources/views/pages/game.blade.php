@extends('layouts.site', ['title' => $game->name.' Top-Up - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">Game top-up</div>
                <h1>{{ $game->name }}</h1>
                <p>{{ $game->description }}</p>
                <div class="flow-steps">
                    <div class="flow-step {{ $verification ? 'done' : 'active' }}" data-step="1">
                        <span>1</span>
                        <strong>Verify account</strong>
                    </div>
                    <div class="flow-step {{ $verification ? 'active' : '' }}" data-step="2">
                        <span>2</span>
                        <strong>Choose package</strong>
                    </div>
                    <div class="flow-step" data-step="3">
                        <span>3</span>
                        <strong>Pay & receive</strong>
                    </div>
                </div>
            </div>
            <div class="hero-art" style="min-height: 360px;">
                <img src="{{ $game->image_url }}" alt="{{ $game->name }}">
                <div class="floating-panel">
                    <h3>Secure checkout</h3>
                    <p>Verify your {{ $game->name }} account first. Packages unlock only after a successful ID check.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            @if (session('warning'))
                <div class="alert" style="margin-bottom: 18px;">{{ session('warning') }}</div>
            @endif

            <div class="verify-board" id="verify-board">
                <div class="form-panel verify-panel">
                    <div class="section-head" style="margin-bottom: 18px;">
                        <div>
                            <div class="eyebrow">Step 1</div>
                            <h2>Verify player account</h2>
                        </div>
                        <span class="pill">Required: {{ $game->required_fields }}</span>
                    </div>

                    <div id="verify-form-wrap" class="{{ $verification ? 'is-hidden' : '' }}">
                        <div class="field">
                            <label for="verify_player_id">Player ID / Username</label>
                            <input id="verify_player_id" type="text" placeholder="Enter exact game ID" autocomplete="off">
                            <p class="field-error" data-field-error id="verify-error"></p>
                        </div>
                        <div class="field">
                            <label for="verify_server">Server / Zone</label>
                            <input id="verify_server" type="text" placeholder="Optional for some games">
                        </div>
                        <button class="btn" type="button" id="verify-btn">
                            <span class="btn-label">Verify account</span>
                        </button>
                    </div>

                    <div id="verify-success" class="{{ $verification ? '' : 'is-hidden' }}">
                        <div class="alert success verify-badge">
                            <strong>Account verified</strong>
                            <p id="verified-player-name">{{ $verification['player_name'] ?? 'Verified player' }}</p>
                            <p>ID: <span id="verified-player-id">{{ $verification['player_id'] ?? '' }}</span></p>
                        </div>
                        <button class="pill" type="button" id="change-account-btn">Use different account</button>
                    </div>
                </div>

                <div class="form-panel package-panel {{ $verification ? '' : 'is-locked' }}" id="package-panel">
                    <div class="section-head" style="margin-bottom: 18px;">
                        <div>
                            <div class="eyebrow">Step 2</div>
                            <h2>Select gem package</h2>
                        </div>
                        <a class="pill" href="{{ route('home') }}#games">All games</a>
                    </div>

                    <div class="product-list" id="product-list">
                        @foreach ($game->products as $product)
                            <div class="product product-card" data-animate style="--delay: {{ $loop->index * 0.05 }}s">
                                <div>
                                    <h3>{{ $product->name }}</h3>
                                    <p>{{ $product->amount_label }}</p>
                                    <div class="price-tag">{{ $product->formatted_price }}</div>
                                </div>
                                @if ($verification)
                                    <a class="btn" href="{{ route('orders.create', [$game->slug, $product->sku]) }}">Continue</a>
                                @else
                                    <button class="btn btn-muted" type="button" disabled>Verify first</button>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="notice" id="package-lock-notice" style="{{ $verification ? 'display:none' : '' }}">
                        Verify your account to unlock packages and continue to checkout.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slug = @json($game->slug);
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const verifyBtn = document.getElementById('verify-btn');
            const verifyFormWrap = document.getElementById('verify-form-wrap');
            const verifySuccess = document.getElementById('verify-success');
            const packagePanel = document.getElementById('package-panel');
            const packageLockNotice = document.getElementById('package-lock-notice');
            const verifyError = document.getElementById('verify-error');
            const playerInput = document.getElementById('verify_player_id');
            const serverInput = document.getElementById('verify_server');
            const productList = document.getElementById('product-list');
            const changeAccountBtn = document.getElementById('change-account-btn');
            const flowSteps = document.querySelectorAll('.flow-step');

            const setStep = (step) => {
                flowSteps.forEach((el) => {
                    const n = Number(el.dataset.step);
                    el.classList.toggle('active', n === step);
                    el.classList.toggle('done', n < step);
                });
            };

            const unlockPackages = (data) => {
                verifyFormWrap.classList.add('is-hidden');
                verifySuccess.classList.remove('is-hidden');
                packagePanel.classList.remove('is-locked');
                packageLockNotice.style.display = 'none';
                document.getElementById('verified-player-name').textContent = data.player_name || 'Verified player';
                document.getElementById('verified-player-id').textContent = data.player_id;
                setStep(2);

                productList.innerHTML = @json($game->products).map((product) => `
                    <div class="product product-card">
                        <div>
                            <h3>${product.name}</h3>
                            <p>${product.amount_label}</p>
                            <div class="price-tag">LKR ${Number(product.price_lkr).toLocaleString()}</div>
                        </div>
                        <a class="btn" href="/order/${slug}/${product.sku}">Continue</a>
                    </div>
                `).join('');
            };

            verifyBtn?.addEventListener('click', async () => {
                verifyError.textContent = '';
                verifyBtn.disabled = true;
                verifyBtn.querySelector('.btn-label').textContent = 'Verifying...';

                try {
                    const response = await fetch(`/games/${slug}/verify`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            player_id: playerInput.value,
                            server: serverInput.value || null,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok || !data.valid) {
                        verifyError.textContent = data.message || 'Verification failed.';
                        verifyError.classList.add('has-error');
                        return;
                    }

                    unlockPackages(data);
                } catch (error) {
                    verifyError.textContent = 'Network error. Please try again.';
                    verifyError.classList.add('has-error');
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtn.querySelector('.btn-label').textContent = 'Verify account';
                }
            });

            changeAccountBtn?.addEventListener('click', async () => {
                await fetch(`/games/${slug}/verify`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                });

                verifyFormWrap.classList.remove('is-hidden');
                verifySuccess.classList.add('is-hidden');
                packagePanel.classList.add('is-locked');
                packageLockNotice.style.display = '';
                playerInput.value = '';
                serverInput.value = '';
                setStep(1);

                productList.innerHTML = @json($game->products).map((product) => `
                    <div class="product product-card">
                        <div>
                            <h3>${product.name}</h3>
                            <p>${product.amount_label}</p>
                            <div class="price-tag">LKR ${Number(product.price_lkr).toLocaleString()}</div>
                        </div>
                        <button class="btn btn-muted" type="button" disabled>Verify first</button>
                    </div>
                `).join('');
            });

            @if ($verification)
                setStep(2);
            @else
                setStep(1);
            @endif
        });
    </script>
@endsection
