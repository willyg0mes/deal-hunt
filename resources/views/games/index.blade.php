@extends('layouts.app')

@section('title', 'Ofertas de jogos | '.config('app.name', 'DealHunt'))
@section('meta_description', 'Catálogo de ofertas de games com filtros por loja, categoria, preço e desconto. Atualizado no DealHunt.')
@section('canonical', route('games.index'))

@section('content')
<div class="max-w-[1600px] mx-auto px-4 sm:px-6 py-8">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: var(--dh-text)">Todos os jogos</h1>
        <p class="mt-1 text-sm text-stone-400">Catálogo completo com filtros avançados</p>
    </div>

    @include('partials.games-filters', [
        'ajax' => false,
        'action' => route('games.index'),
        'stores' => $stores,
        'categories' => $categories,
        'showFree' => true,
        'showDiscount' => true,
        'showPrice' => true,
    ])

    <div id="games-results" class="dh-catalog dh-catalog--grid" data-catalog-root data-layout="grid">
        @include('partials.games-list', ['games' => $games])
    </div>
</div>
@endsection
