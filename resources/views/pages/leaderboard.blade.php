@extends('layouts.site', ['title' => 'Leaderboard - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="eyebrow">Leaderboard</div>
                    <h1>Top customers</h1>
                    <p>Daily ranking from completed orders. The production version should refresh this from the orders table every 24 hours.</p>
                </div>
            </div>
            <div class="table-panel">
                <table>
                    <thead>
                        <tr><th>Rank</th><th>Player</th><th>Orders</th><th>Favorite game</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($leaders as $leader)
                            <tr>
                                <td>#{{ $loop->iteration }}</td>
                                <td>{{ $leader['name'] }}</td>
                                <td>{{ $leader['orders'] }}</td>
                                <td>{{ $leader['game'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No completed orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
