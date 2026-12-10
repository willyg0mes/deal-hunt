@props(['game'])

@php
    $isInWishlist = auth()->check()
        ? auth()->user()->wishlist()->where('game_id', $game->id)->exists()
        : false;
@endphp

<article {{ $attributes->merge(['class' => 'dh-game-card group']) }}>
    <a href="{{ route('games.show', $game) }}" class="dh-cover-zoom relative block w-full game-cover overflow-hidden bg-stone-900">
        <img
            src="{{ $game->optimized_image }}"
            alt="{{ $game->title }}"
            class="absolute inset-0 h-full w-full object-cover object-center"
            loading="lazy"
            decoding="async"
            width="460"
            height="215"
            onerror="this.onerror=null; this.src='{{ $game->placeholderCoverUrl() }}';"
        />
        <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(to top, var(--dh-cover-fade) 0%, transparent 55%);"></div>
        <x-deal-badge :game="$game" />
        <x-store-chip :game="$game" class="absolute top-2 right-2" />
    </a>

    <div class="flex flex-1 flex-col gap-1.5 p-3 sm:p-3.5">
        <h3 class="line-clamp-2 min-h-[2.4rem] text-sm font-bold leading-snug sm:text-[0.95rem]" style="color: var(--dh-text)">
            <a href="{{ route('games.show', $game) }}" class="transition-colors hover:text-rose-500 dark:hover:text-rose-300">{{ $game->title }}</a>
        </h3>

        <div class="mt-auto space-y-2 pt-1">
            <div class="flex items-end justify-between gap-2">
                <x-price-block :game="$game" size="sm" />
                @if(! $game->isCurrentlyFree() && $game->discount_percent > 0)
                    <span class="rounded-md bg-emerald-500/15 px-1.5 py-0.5 text-[10px] font-extrabold text-emerald-600 dark:text-emerald-400">
                        -{{ $game->discount_percent }}%
                    </span>
                @endif
            </div>

            @if(! $game->isCurrentlyFree() && $game->deal_ends_at)
                @php
                    $dealEndsAt = $game->deal_ends_at instanceof \Carbon\Carbon
                        ? $game->deal_ends_at
                        : \Carbon\Carbon::parse($game->deal_ends_at);
                @endphp
                <p class="text-[10px] font-medium text-amber-600 dark:text-amber-400/90">
                    Até {{ $dealEndsAt->format('d/m H:i') }}
                    @if($dealEndsAt->isToday())
                        · hoje
                    @elseif($dealEndsAt->isTomorrow())
                        · amanhã
                    @endif
                </p>
            @elseif($game->isTemporarilyFreeActive() && $game->free_temporary_until)
                <p class="text-[10px] font-medium text-sky-600 dark:text-sky-400/90">
                    Free até {{ $game->free_temporary_until->format('d/m H:i') }}
                </p>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('games.show', $game) }}" class="dh-btn-primary flex-1 !min-h-10 !rounded-lg !px-3 !py-2 text-center text-xs sm:text-sm">
                    {{ $game->isCurrentlyFree() ? 'Pegar' : 'Oferta' }}
                </a>

                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $game) }}" class="wishlist-form" data-game-id="{{ $game->id }}">
                        @csrf
                        <button
                            type="submit"
                            class="dh-btn-ghost !min-h-10 !rounded-lg !px-2.5 !py-2 wishlist-btn {{ $isInWishlist ? '!border-amber-400 !bg-amber-500 !text-white' : '' }}"
                            title="{{ $isInWishlist ? 'Remover da wishlist' : 'Adicionar à wishlist' }}"
                            data-in-wishlist="{{ $isInWishlist ? 'true' : 'false' }}"
                            aria-label="{{ $isInWishlist ? 'Remover da wishlist' : 'Adicionar à wishlist' }}"
                        >
                            <span class="wishlist-icon">
                                @if($isInWishlist)
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                @endif
                            </span>
                        </button>
                    </form>
                @else
                    <button type="button" onclick="showLoginPrompt()" class="dh-btn-ghost !min-h-10 !rounded-lg !px-2.5 !py-2" title="Faça login para adicionar à wishlist" aria-label="Adicionar à wishlist">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                @endauth
            </div>
        </div>
    </div>
</article>
