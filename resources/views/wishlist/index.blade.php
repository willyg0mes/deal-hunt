@extends('layouts.app')

@section('title', 'Wishlist | '.config('app.name', 'DealHunt'))
@section('meta_robots', 'noindex,nofollow')

@section('content')
<div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8">
    <div class="dh-panel mb-6 p-4 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl" style="color: var(--dh-text)">Wishlist</h1>
                <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">
                    @if($games->isEmpty())
                        Adicione jogos para acompanhar quedas de preço.
                    @else
                        {{ $games->count() }} {{ $games->count() === 1 ? 'jogo' : 'jogos' }} acompanhados
                    @endif
                </p>
            </div>
            @if(!$games->isEmpty())
                <div class="flex flex-wrap items-center gap-3 sm:justify-end">
                    @include('partials.catalog-layout-switcher')
                    <div class="rounded-xl border border-rose-500/15 bg-stone-950/60 px-4 py-3 sm:text-right">
                        <p class="text-xs text-stone-500">Valor atual estimado</p>
                        <p class="text-xl font-extrabold tabular-nums text-emerald-400">
                            <x-price :price="$games->sum('sale_price')" />
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($games->isEmpty())
        <div class="dh-panel px-6 py-16 text-center">
            <div class="mx-auto max-w-md">
                <svg class="mx-auto mb-5 h-16 w-16 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <h2 class="text-lg font-bold text-white">Sua wishlist está vazia</h2>
                <p class="mt-2 text-sm text-stone-400">
                    Explore ofertas e salve os jogos que quer acompanhar. Você recebe alerta quando o preço cair.
                </p>
                <a href="{{ route('games.index') }}" class="dh-btn-primary mt-6 inline-flex">
                    Explorar jogos
                </a>
            </div>
        </div>
    @else
        <div class="dh-catalog dh-catalog--grid mb-8" data-catalog-root data-layout="grid">
            <div class="dh-stagger dh-catalog-grid dh-select-group">
                @foreach($games as $game)
                    <x-game-card :game="$game" />
                @endforeach
            </div>
        </div>

        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-4 text-base font-bold text-white sm:text-lg">Resumo</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3 text-center">
                    <p class="text-xl font-extrabold tabular-nums text-white">{{ $games->count() }}</p>
                    <p class="mt-0.5 text-xs text-stone-500">Jogos</p>
                </div>
                <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3 text-center">
                    <p class="text-xl font-extrabold tabular-nums text-emerald-400">
                        <x-price :price="$games->sum('sale_price')" />
                    </p>
                    <p class="mt-0.5 text-xs text-stone-500">Valor atual</p>
                </div>
                <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3 text-center">
                    <p class="text-xl font-extrabold tabular-nums text-rose-300">
                        <x-price :price="max(0, $games->sum('normal_price') - $games->sum('sale_price'))" />
                    </p>
                    <p class="mt-0.5 text-xs text-stone-500">Economia</p>
                </div>
                <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3 text-center">
                    <p class="text-xl font-extrabold tabular-nums text-amber-300">
                        {{ round($games->avg('discount_percent') ?? 0) }}%
                    </p>
                    <p class="mt-0.5 text-xs text-stone-500">Desconto médio</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
