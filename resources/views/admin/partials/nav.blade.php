@php
    $isMobile = ($variant ?? 'desktop') === 'mobile';
    $active = 'bg-rose-600 text-white shadow-lg nav-active';
    $idle = 'text-stone-300 hover:bg-rose-950/50 hover:text-white';
    $iconActive = 'text-white';
    $iconIdle = 'text-rose-300/80 group-hover:text-white';
@endphp

<nav class="flex-1 p-4 space-y-2 overflow-y-auto min-h-0">
    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.dashboard') ? $active : $idle }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.dashboard') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2H3a2 2 0 00-2 2v2a2 2 0 002 2z"/>
        </svg>
        Dashboard
        @if(request()->routeIs('admin.dashboard'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
        @endif
    </a>

    <a href="{{ route('admin.users') }}"
       class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.users*') ? $active : $idle }}">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.users*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        Usuários
        @if(request()->routeIs('admin.users*'))
            <span class="ml-auto w-2 h-2 bg-white rounded-full"></span>
        @endif
    </a>

    <div class="py-2"><div class="border-t border-rose-500/15"></div></div>

    <div class="space-y-2">
        <p class="px-4 text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Sistema</p>

        <a href="{{ route('admin.translations.index') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.translations*') ? $active : $idle }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.translations*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
            </svg>
            Traduções
        </a>

        <a href="{{ route('admin.currency.index') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.currency*') ? $active : $idle }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.currency*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Moedas & taxas
        </a>

        <a href="{{ route('admin.free-games.index') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.free-games*') ? $active : $idle }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.free-games*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Jogos gratuitos
        </a>

        <a href="{{ route('admin.controls') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.controls*') ? $active : $idle }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.controls*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
            </svg>
            Controles
        </a>

        <a href="{{ route('admin.logs') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('admin.logs*') ? $active : $idle }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.logs*') ? $iconActive : $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Logs
        </a>
    </div>

    <div class="py-2"><div class="border-t border-rose-500/15"></div></div>

    <div class="space-y-2">
        <p class="px-4 text-[11px] font-semibold text-stone-500 uppercase tracking-wider">Operações</p>

        <button id="{{ $isMobile ? 'fetch-deals-btn-mobile' : 'fetch-deals-btn' }}" type="button"
                class="sidebar-item group w-full flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ $idle }}">
            <svg class="w-5 h-5 mr-3 {{ $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Buscar deals
            <span id="{{ $isMobile ? 'loading-spinner-mobile' : 'loading-spinner' }}" class="ml-auto hidden">
                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
        </button>

        <button id="{{ $isMobile ? 'fetch-free-games-btn-mobile' : 'fetch-free-games-btn' }}" type="button"
                class="sidebar-item group w-full flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ $idle }}">
            <svg class="w-5 h-5 mr-3 {{ $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
            </svg>
            Buscar free
            <span id="{{ $isMobile ? 'loading-spinner-free-mobile' : 'loading-spinner-free' }}" class="ml-auto hidden">
                <svg class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </span>
        </button>

        <a href="{{ route('games.index') }}"
           class="sidebar-item group flex items-center px-4 py-3 text-sm font-medium rounded-xl {{ $idle }}">
            <svg class="w-5 h-5 mr-3 {{ $iconIdle }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Site público
            <svg class="w-4 h-4 ml-auto text-stone-500 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>
    </div>
</nav>
