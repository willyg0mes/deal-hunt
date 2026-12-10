@extends('layouts.app')

@section('title', 'Jogos grátis agora | '.config('app.name', 'DealHunt'))
@section('meta_description', 'Lista de jogos gratuitos e free-to-play atualizada. Pegue grátis no DealHunt.')
@section('canonical', route('games.free'))

@section('content')
<div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: var(--dh-text)">Jogos gratuitos</h1>
        <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Free-to-play permanente e promoções Steam grátis agora</p>
    </div>

    @include('partials.games-filters', [
        'ajax' => false,
        'action' => route('games.free'),
        'stores' => $stores,
        'categories' => $categories,
        'showFree' => false,
        'showDiscount' => false,
        'showPrice' => false,
    ])

    <div id="games-results" class="dh-catalog dh-catalog--grid" data-catalog-root data-layout="grid">
        @include('partials.games-list', ['games' => $games])
    </div>
</div>
@endsection
