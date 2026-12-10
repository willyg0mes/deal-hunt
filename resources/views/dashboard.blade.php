@extends('layouts.app')

@section('title', 'Minha conta | '.config('app.name', 'DealHunt'))
@section('meta_robots', 'noindex,nofollow')

@section('content')
<div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl" style="color: var(--dh-text)">Minha conta</h1>
        <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Atalhos para wishlist, alertas e perfil</p>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
        <a href="{{ route('wishlist.index') }}" class="dh-panel p-4 transition hover:border-rose-400/40 sm:p-5">
            <p class="text-xs font-medium" style="color: var(--dh-text-muted)">Wishlist</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums" style="color: var(--dh-text)">{{ $wishlistCount }}</p>
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-300">Ver lista</p>
        </a>
        <a href="{{ route('notifications.index') }}" class="dh-panel p-4 transition hover:border-rose-400/40 sm:p-5">
            <p class="text-xs font-medium" style="color: var(--dh-text-muted)">Não lidas</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums" style="color: var(--dh-text)">{{ $unreadCount }}</p>
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-300">Abrir alertas</p>
        </a>
        <a href="{{ route('profile.edit') }}" class="dh-panel col-span-2 p-4 transition hover:border-rose-400/40 sm:col-span-1 sm:p-5">
            <p class="text-xs font-medium" style="color: var(--dh-text-muted)">Perfil</p>
            <p class="mt-1 truncate text-lg font-bold" style="color: var(--dh-text)">{{ auth()->user()->name }}</p>
            <p class="mt-2 text-xs font-semibold text-rose-600 dark:text-rose-300">Editar conta</p>
        </a>
    </div>

    <div class="dh-panel p-4 sm:p-6">
        <div class="mb-4 flex items-end justify-between gap-3">
            <div>
                <h2 class="text-base font-bold sm:text-lg" style="color: var(--dh-text)">Na wishlist</h2>
                <p class="text-sm" style="color: var(--dh-text-muted)">Últimos jogos acompanhados</p>
            </div>
            <a href="{{ route('wishlist.index') }}" class="text-sm font-semibold text-rose-600 dark:text-rose-300">Ver todas</a>
        </div>

        @if($wishlistGames->isEmpty())
            <div class="rounded-xl border border-dashed border-rose-500/20 px-4 py-10 text-center">
                <p class="font-semibold" style="color: var(--dh-text)">Wishlist vazia</p>
                <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Salve jogos para receber alertas de preço.</p>
                <a href="{{ route('games.index') }}" class="dh-btn-primary mt-5 inline-flex">Explorar jogos</a>
            </div>
        @else
            <div class="dh-stagger dh-select-group grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3">
                @foreach($wishlistGames as $game)
                    <x-game-card :game="$game" />
                @endforeach
            </div>
        @endif
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('games.free') }}" class="dh-btn-ghost">Jogos grátis</a>
        <a href="{{ route('home') }}" class="dh-btn-ghost">Ofertas</a>
        @if(auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}" class="dh-btn-primary">Painel admin</a>
        @endif
    </div>
</div>
@endsection
