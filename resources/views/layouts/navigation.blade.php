@php
    use Illuminate\Support\Facades\Auth;

    $unreadCount = 0;
    $unreadBadge = '0';
    $previewNotifications = collect();
    if (Auth::check()) {
        $unreadCount = Auth::user()->notifications()->where('read', false)->count();
        $unreadBadge = $unreadCount > 99 ? '99+' : (string) $unreadCount;
        $previewNotifications = Auth::user()
            ->notifications()
            ->with('game')
            ->latest()
            ->limit(8)
            ->get();
    }
@endphp

<header
    x-data="{
        menuOpen: false,
        userOpen: false,
        notifOpen: false,
        dark: document.documentElement.classList.contains('dark'),
        init() {
            this.syncIcons();
            this.$watch('menuOpen', (v) => {
                document.body.classList.toggle('overflow-hidden', v);
            });
            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.menuOpen = false;
                    this.userOpen = false;
                    this.notifOpen = false;
                }
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    this.menuOpen = false;
                }
            });
        },
        syncIcons() {
            this.dark = document.documentElement.classList.contains('dark');
        },
        toggleTheme() {
            const next = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', next);
            localStorage.setItem('darkMode', next ? 'true' : 'false');
            this.syncIcons();
        },
        closeAll() {
            this.menuOpen = false;
            this.userOpen = false;
            this.notifOpen = false;
        }
    }"
    class="dh-nav fixed inset-x-0 top-0 z-[200]"
>
    <div class="relative z-[201] mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center gap-2.5" aria-label="DealHunt — início" @click="closeAll()">
            <img
                src="{{ asset('images/brand/icon.png') }}"
                alt=""
                width="36"
                height="36"
                class="h-9 w-9 rounded-lg object-cover ring-1 ring-white/25 shadow-md"
            />
            <x-brand-wordmark class="hidden h-6 sm:block" />
            <span class="text-base font-extrabold tracking-wide text-white sm:hidden">
                Deal<span class="text-rose-200">Hunt</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Principal">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white {{ request()->routeIs('home') ? 'bg-white/15 text-white' : '' }}">Ofertas</a>
            <a href="{{ route('games.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white {{ request()->routeIs('games.index') ? 'bg-white/15 text-white' : '' }}">Jogos</a>
            <a href="{{ route('games.free') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white {{ request()->routeIs('games.free') ? 'bg-white/15 text-white' : '' }}">Grátis</a>
            @auth
                <a href="{{ route('wishlist.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-white/85 hover:bg-white/10 hover:text-white {{ request()->routeIs('wishlist.*') ? 'bg-white/15 text-white' : '' }}">Wishlist</a>
            @endauth
        </nav>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <button
                type="button"
                @click="toggleTheme()"
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-white/85 hover:bg-white/10 hover:text-white"
                :title="dark ? 'Tema claro' : 'Tema escuro'"
                :aria-label="dark ? 'Ativar tema claro' : 'Ativar tema escuro'"
            >
                <svg x-show="dark" x-cloak class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path>
                </svg>
                <svg x-show="!dark" x-cloak class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                </svg>
            </button>

            @auth
                <div class="relative">
                    <button
                        type="button"
                        @click="notifOpen = !notifOpen; userOpen = false; menuOpen = false"
                        class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl text-white/85 hover:bg-white/10 hover:text-white"
                        :aria-expanded="notifOpen.toString()"
                        aria-label="Notificações"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute right-1.5 top-1.5 min-w-[1.1rem] rounded-full bg-white px-1 text-center text-[10px] font-bold leading-4 text-rose-700" x-ref="notifBadge">{{ $unreadBadge }}</span>
                        @endif
                    </button>

                    <div
                        x-show="notifOpen"
                        x-cloak
                        @click.outside="notifOpen = false"
                        x-transition.opacity.duration.150ms
                        class="absolute right-0 mt-2 w-[min(100vw-1.5rem,22rem)] overflow-hidden rounded-2xl border border-rose-500/20 bg-stone-950 shadow-2xl"
                    >
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
                            <p class="text-sm font-bold text-white">Notificações</p>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.markAll') }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] font-semibold text-rose-300 hover:text-rose-200">Marcar lidas</button>
                                </form>
                            @endif
                        </div>
                        <ul class="max-h-80 overflow-y-auto">
                            @forelse($previewNotifications as $notification)
                                <li class="border-b border-white/5 {{ $notification->read ? 'opacity-70' : 'bg-rose-950/30' }}">
                                    <div class="px-4 py-3">
                                        <p class="text-sm leading-snug {{ $notification->read ? 'text-stone-400' : 'font-semibold text-stone-100' }}">
                                            {{ \Illuminate\Support\Str::limit($notification->message, 110) }}
                                        </p>
                                        <div class="mt-2 flex items-center justify-between gap-2">
                                            <span class="text-[11px] text-stone-500">{{ $notification->created_at->diffForHumans() }}</span>
                                            <div class="flex items-center gap-2">
                                                @if($notification->game)
                                                    <a href="{{ route('games.show', $notification->game) }}" class="text-[11px] font-semibold text-rose-300 hover:text-rose-200" @click="notifOpen=false">Ver jogo</a>
                                                @endif
                                                @if(! $notification->read)
                                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                                        @csrf
                                                        <button type="submit" class="text-[11px] text-stone-400 hover:text-white">Lida</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="px-4 py-8 text-center text-sm text-stone-500">Nenhuma notificação ainda.</li>
                            @endforelse
                        </ul>
                        <a href="{{ route('notifications.index') }}" class="block border-t border-white/10 px-4 py-3 text-center text-sm font-semibold text-rose-300 hover:bg-rose-950/40" @click="notifOpen=false">
                            Ver todas
                        </a>
                    </div>
                </div>
            @endauth

            <div class="relative hidden lg:block">
                <button
                    type="button"
                    @click="userOpen = !userOpen; menuOpen = false; notifOpen = false"
                    class="inline-flex min-h-11 items-center gap-2 rounded-xl px-2.5 py-1.5 text-sm font-semibold text-white/90 hover:bg-white/10"
                    :aria-expanded="userOpen.toString()"
                >
                    @auth
                        <img src="{{ asset(Auth::user()->profile_photo_url ?? 'images/default-avatar.png') }}" alt="" class="h-8 w-8 rounded-full object-cover ring-1 ring-white/30" />
                        <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                    @else
                        <span>Conta</span>
                    @endauth
                    <svg class="h-4 w-4 opacity-80" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </button>

                <div
                    x-show="userOpen"
                    x-cloak
                    @click.outside="userOpen = false"
                    x-transition.opacity.duration.150ms
                    class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-rose-500/20 bg-stone-950 py-1 shadow-2xl"
                >
                    @auth
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-sm text-stone-200 hover:bg-rose-950/50" @click="userOpen=false">Minha conta</a>
                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-2.5 text-sm text-stone-200 hover:bg-rose-950/50" @click="userOpen=false">Wishlist</a>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-stone-200 hover:bg-rose-950/50" @click="userOpen=false">Editar conta</a>
                        @if(auth()->user()->is_admin)
                            <div class="my-1 border-t border-white/10"></div>
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-rose-300 hover:bg-rose-950/50" @click="userOpen=false">Painel admin</a>
                        @endif
                        <div class="my-1 border-t border-white/10"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm text-stone-200 hover:bg-rose-950/50">Sair</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-2.5 text-sm text-stone-200 hover:bg-rose-950/50" @click="userOpen=false">Entrar</a>
                        <a href="{{ route('register') }}" class="block px-4 py-2.5 text-sm text-stone-200 hover:bg-rose-950/50" @click="userOpen=false">Criar conta</a>
                    @endauth
                </div>
            </div>

            <button
                type="button"
                class="relative z-[202] inline-flex h-11 w-11 items-center justify-center rounded-xl text-white hover:bg-white/10 lg:hidden"
                @click="menuOpen = !menuOpen; userOpen = false; notifOpen = false"
                :aria-expanded="menuOpen.toString()"
                aria-controls="mobile-drawer"
                aria-label="Abrir menu"
            >
                <svg x-show="!menuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="menuOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <template x-teleport="body">
        <div
            x-show="menuOpen"
            x-cloak
            class="fixed inset-0 z-[300] lg:hidden"
            @keydown.escape.window="menuOpen = false"
        >
            <div
                class="absolute inset-0 bg-black/60"
                @click="menuOpen = false"
                x-transition.opacity.duration.200ms
            ></div>

            <aside
                id="mobile-drawer"
                class="dh-drawer absolute right-0 top-0 h-full"
                x-show="menuOpen"
                x-transition:enter="transform transition ease-out duration-200"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-150"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
            >
                <div class="flex items-center justify-between border-b border-rose-500/15 px-4 py-4">
                    <div class="min-w-0">
                        @auth
                            <p class="truncate text-sm font-bold">{{ Auth::user()->name }}</p>
                            <p class="text-xs" style="color: var(--dh-text-muted)">Conta DealHunt</p>
                        @else
                            <p class="text-sm font-bold">Menu</p>
                            <p class="text-xs" style="color: var(--dh-text-muted)">Explore ofertas</p>
                        @endauth
                    </div>
                    <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl hover:bg-rose-500/10" @click="menuOpen = false" aria-label="Fechar menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menu mobile">
                    <a href="{{ route('home') }}" class="dh-drawer-link" @click="menuOpen=false" @if(request()->routeIs('home')) aria-current="page" @endif>Ofertas</a>
                    <a href="{{ route('games.index') }}" class="dh-drawer-link" @click="menuOpen=false" @if(request()->routeIs('games.index')) aria-current="page" @endif>Jogos</a>
                    <a href="{{ route('games.free') }}" class="dh-drawer-link" @click="menuOpen=false" @if(request()->routeIs('games.free')) aria-current="page" @endif>Grátis agora</a>
                    @auth
                        <div class="my-2 border-t border-rose-500/15"></div>
                        <a href="{{ route('dashboard') }}" class="dh-drawer-link" @click="menuOpen=false">Minha conta</a>
                        <a href="{{ route('wishlist.index') }}" class="dh-drawer-link" @click="menuOpen=false">Wishlist</a>
                        <a href="{{ route('notifications.index') }}" class="dh-drawer-link" @click="menuOpen=false">
                            <span class="flex-1">Notificações</span>
                            @if($unreadCount > 0)
                                <span class="rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">{{ $unreadBadge }}</span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}" class="dh-drawer-link" @click="menuOpen=false">Editar conta</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="dh-drawer-link" @click="menuOpen=false">Painel admin</a>
                        @endif
                    @else
                        <div class="my-2 border-t border-rose-500/15"></div>
                        <a href="{{ route('login') }}" class="dh-drawer-link" @click="menuOpen=false">Entrar</a>
                        <a href="{{ route('register') }}" class="dh-drawer-link" @click="menuOpen=false">Criar conta</a>
                    @endauth
                </nav>

                @auth
                    <div class="border-t border-rose-500/15 p-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dh-btn-ghost w-full">Sair</button>
                        </form>
                    </div>
                @endauth
            </aside>
        </div>
    </template>
</header>
