@props(['game'])

@php
    $isInWishlist = auth()->check()
        ? auth()->user()->wishlist()->where('game_id', $game->id)->exists()
        : false;
@endphp

<article
    {{ $attributes->merge(['class' => 'dh-game-card group']) }}
    data-hover-preview
    data-preview-url="{{ route('games.hover-preview', $game) }}"
    data-preview-title="{{ $game->title }}"
>
    <a href="{{ route('games.show', $game) }}" class="dh-cover-zoom dh-img-shell is-loading relative block w-full overflow-hidden bg-stone-900 aspect-[460/300] sm:aspect-[460/280]">
        <img
            src="{{ $game->optimized_image }}"
            alt="{{ $game->title }}"
            class="absolute inset-0 h-full w-full {{ $game->coverObjectFitClass() }}"
            loading="lazy"
            decoding="async"
            width="460"
            height="280"
            onload="this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
            onerror="this.onerror=null; this.src='{{ $game->placeholderCoverUrl() }}'; this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
        />

        <div class="pointer-events-none absolute inset-0 z-[1] dh-card-scrim"></div>

        <x-deal-badge :game="$game" />
        <x-store-chip :game="$game" class="absolute top-2.5 right-2.5 z-[2]" />

        <div class="absolute inset-x-0 bottom-0 z-[2] space-y-1.5 p-3 sm:p-3.5">
            <h3 class="line-clamp-2 text-sm font-extrabold leading-snug text-white drop-shadow sm:text-[0.95rem]">
                {{ $game->title }}
            </h3>

            <div class="flex items-end justify-between gap-2">
                <div class="min-w-0">
                    @if($game->isCurrentlyFree())
                        <p class="text-base font-extrabold tracking-tight text-emerald-300 sm:text-lg">Grátis</p>
                    @else
                        <div class="flex flex-wrap items-baseline gap-1.5">
                            <span class="text-base font-extrabold tracking-tight tabular-nums text-emerald-300 sm:text-lg">
                                <x-price :price="$game->sale_price" />
                            </span>
                            @if($game->normal_price > $game->sale_price)
                                <span class="text-[11px] font-medium tabular-nums text-white/55 line-through">
                                    <x-price :price="$game->normal_price" />
                                </span>
                            @endif
                        </div>
                    @endif

                    @if(! $game->isCurrentlyFree() && $game->deal_ends_at)
                        @php
                            $dealEndsAt = $game->deal_ends_at instanceof \Carbon\Carbon
                                ? $game->deal_ends_at
                                : \Carbon\Carbon::parse($game->deal_ends_at);
                        @endphp
                        <p class="mt-0.5 text-[10px] font-medium text-amber-200/90">
                            Até {{ $dealEndsAt->format('d/m H:i') }}
                            @if($dealEndsAt->isToday()) · hoje
                            @elseif($dealEndsAt->isTomorrow()) · amanhã
                            @endif
                        </p>
                    @elseif($game->isTemporarilyFreeActive() && $game->free_temporary_until)
                        <p class="mt-0.5 text-[10px] font-medium text-sky-200/90">
                            Free até {{ $game->free_temporary_until->format('d/m H:i') }}
                        </p>
                    @endif
                </div>

                <span class="shrink-0 rounded-lg bg-white/15 px-2.5 py-1.5 text-[11px] font-bold text-white backdrop-blur-sm ring-1 ring-white/20 transition group-hover:bg-sky-400/90 group-hover:text-stone-950 group-hover:ring-sky-200/50">
                    {{ $game->isCurrentlyFree() ? 'Pegar' : 'Ver' }}
                </span>
            </div>
        </div>
    </a>

    <div class="dh-card-wish absolute right-2.5 top-12 z-[3] sm:top-14">
        @auth
            <form method="POST" action="{{ route('wishlist.toggle', $game) }}" class="wishlist-form" data-game-id="{{ $game->id }}" @click.stop>
                @csrf
                <button
                    type="submit"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/45 text-white shadow-lg ring-1 ring-white/20 backdrop-blur-sm transition hover:bg-rose-600 wishlist-btn {{ $isInWishlist ? '!bg-amber-500 !ring-amber-300/50' : '' }}"
                    title="{{ $isInWishlist ? 'Remover da wishlist' : 'Adicionar à wishlist' }}"
                    data-in-wishlist="{{ $isInWishlist ? 'true' : 'false' }}"
                    aria-label="{{ $isInWishlist ? 'Remover da wishlist' : 'Adicionar à wishlist' }}"
                >
                    <span class="wishlist-icon">
                        @if($isInWishlist)
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                        @else
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        @endif
                    </span>
                </button>
            </form>
        @else
            <button
                type="button"
                onclick="event.preventDefault(); showLoginPrompt()"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/45 text-white shadow-lg ring-1 ring-white/20 backdrop-blur-sm transition hover:bg-rose-600"
                title="Faça login para adicionar à wishlist"
                aria-label="Adicionar à wishlist"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </button>
        @endauth
    </div>
</article>
