@extends('layouts.site', ['title' => $title.' - GemTopUp'])

@section('content')
    <section class="section">
        <div class="container">
            <div class="form-panel">
                <div class="eyebrow">GemTopUp</div>
                <h1>{{ $title }}</h1>
                <p>{{ $body }}</p>
                <a class="btn" href="{{ route('home') }}#games">Start an order</a>
            </div>
        </div>
    </section>
@endsection
