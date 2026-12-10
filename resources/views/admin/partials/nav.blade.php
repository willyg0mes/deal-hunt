@php
    $isMobile = ($variant ?? 'desktop') === 'mobile';
    $active = 'bg-rose-600 text-white shadow-lg nav-active';
    $idle = 'text-stone-300 hover:bg-rose-950/50 hover:text-white';
    $iconActive = 'text-white';
    $iconIdle = 'text-rose-300/80 group-hover:text-white';
@endphp

<nav class="flex-1 space-y-2 overflow-y-auto p-4 min-h-0">
    <p class="px-4 text-[11px] font-semibold uppercase tracking-wider text-stone-500">Monitoramento</p>

    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Visão geral
    </a>

    <a href="{{ route('admin.controls') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.controls*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.controls*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Operações
    </a>

    <a href="{{ route('admin.logs') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.logs*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.logs*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Logs
    </a>

    <div class="py-2"><div class="border-t border-rose-500/15"></div></div>
    <p class="px-4 text-[11px] font-semibold uppercase tracking-wider text-stone-500">Catálogo</p>

    <a href="{{ route('admin.free-games.index') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.free-games*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.free-games*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
        </svg>
        Jogos grátis
    </a>

    <a href="{{ route('admin.translations.index') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.translations*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.translations*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
        </svg>
        Traduções
    </a>

    <a href="{{ route('admin.currency.index') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.currency*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.currency*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Moedas
    </a>

    <div class="py-2"><div class="border-t border-rose-500/15"></div></div>
    <p class="px-4 text-[11px] font-semibold uppercase tracking-wider text-stone-500">Pessoas</p>

    <a href="{{ route('admin.users') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ request()->routeIs('admin.users*') ? $active : $idle }}">
        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.users*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        Usuários
    </a>

    <div class="py-2"><div class="border-t border-rose-500/15"></div></div>

    <a href="{{ route('home') }}"
       class="sidebar-item group flex items-center rounded-xl px-4 py-3 text-sm font-medium {{ $idle }}">
        <svg class="mr-3 h-5 w-5 {{ $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
        Site público
    </a>
</nav>
