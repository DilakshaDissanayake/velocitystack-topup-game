@extends('layouts.site', ['title' => 'GemTopUp - Fast Game Top-Ups'])

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <div class="eyebrow">Sri Lanka game recharge</div>
                <h1>GemTopUp</h1>
                <p>Fast top-ups for Free Fire, Mobile Legends, PUBG Mobile, and Roblox with LKR pricing, clean order tracking, and a checkout flow built for local players.</p>
                <div class="hero-actions">
                    <a class="btn" href="#games">Browse games</a>
                    <a class="btn secondary" href="{{ route('leaderboard') }}">View leaderboard</a>
                </div>
                <div class="stats">
                    @foreach ($stats as $stat)
                        <div class="stat">
                            <strong>{{ $stat['value'] }}</strong>
                            <span>{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="hero-art">
                <img src="https://images.unsplash.com/photo-1560253023-3ec5d502959f?auto=format&fit=crop&w=1100&q=80" alt="Gaming setup">
                <div class="floating-panel">
                    <h3>Quick order lane</h3>
                    <p>Pick the game, enter the exact player ID, choose a package, and keep the order status page open until delivery completes.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="games" class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Available now</div>
                    <h2>Choose your game</h2>
                </div>
                <a class="pill" href="{{ route('wallet') }}">Wallet checkout ready</a>
            </div>
            <div class="grid">
                @foreach ($games as $game)
                    <a class="card" href="{{ route('games.show', $game->slug) }}">
                        <img src="{{ $game->image_url }}" alt="{{ $game->name }}">
                        <div class="card-body">
                            <h3>{{ $game->name }}</h3>
                            <p>{{ $game->description }}</p>
                            <div class="price-tag">{{ $game->required_fields }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Today</div>
                    <h2>Top customers</h2>
                </div>
                <a class="pill" href="{{ route('leaderboard') }}">Full leaderboard</a>
            </div>
            <div class="table-panel">
                <table>
                    <thead>
                        <tr><th>Player</th><th>Orders</th><th>Favorite game</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($leaders as $leader)
                            <tr>
                                <td>{{ $leader['name'] }}</td>
                                <td>{{ $leader['orders'] }}</td>
                                <td>{{ $leader['game'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No completed orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
