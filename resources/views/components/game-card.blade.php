@props(['game'])

@php
    $isInWishlist = auth()->check()
        ? auth()->user()->wishlist()->where('game_id', $game->id)->exists()
        : false;
@endphp

<article {{ $attributes->merge(['class' => 'dh-reveal dh-card-lift group flex flex-col overflow-hidden rounded-2xl border border-rose-500/10 bg-stone-950/80']) }}>
    <a href="{{ route('games.show', $game) }}" class="dh-cover-zoom relative block w-full game-cover overflow-hidden bg-black">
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
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
        <x-deal-badge :game="$game" />
        <x-store-chip :game="$game" class="absolute top-2 right-2" />
    </a>

    <div class="flex flex-1 flex-col gap-2 p-3.5 sm:p-4">
        <h3 class="min-h-[2.5rem] text-sm sm:text-base font-bold leading-snug text-white line-clamp-2">
            <a href="{{ route('games.show', $game) }}" class="hover:text-rose-300 transition-colors">{{ $game->title }}</a>
        </h3>

        @if($game->categories->count() > 0)
            <div class="flex flex-wrap gap-1">
                @foreach($game->categories->take(2) as $category)
                    <span class="rounded bg-stone-800/90 px-1.5 py-0.5 text-[10px] uppercase tracking-wide text-stone-300">{{ $category->name }}</span>
                @endforeach
                @if($game->categories->count() > 2)
                    <span class="text-[10px] text-stone-500">+{{ $game->categories->count() - 2 }}</span>
                @endif
            </div>
        @endif

        <div class="mt-auto border-t border-stone-800/80 pt-2">
            <x-price-block :game="$game" class="mb-2" />

            @if(! $game->isCurrentlyFree() && $game->deal_ends_at)
                <div class="mb-2 text-[11px] text-amber-400/90">
                    @php
                        $dealEndsAt = $game->deal_ends_at instanceof \Carbon\Carbon
                            ? $game->deal_ends_at
                            : \Carbon\Carbon::parse($game->deal_ends_at);
                    @endphp
                    Até {{ $dealEndsAt->format('d/m H:i') }}
                    @if($dealEndsAt->isToday())
                        <span class="font-semibold text-rose-400">(hoje)</span>
                    @elseif($dealEndsAt->isTomorrow())
                        <span class="font-semibold text-amber-300">(amanhã)</span>
                    @elseif($dealEndsAt->isFuture())
                        @php $daysLeft = max(1, (int) ceil(now()->diffInDays($dealEndsAt))); @endphp
                        @if($daysLeft <= 7)
                            <span class="font-semibold text-amber-300">({{ $daysLeft }}d)</span>
                        @endif
                    @endif
                </div>
            @elseif($game->isTemporarilyFreeActive() && $game->free_temporary_until)
                <div class="mb-2 text-[11px] text-sky-400/90">
                    Free até {{ $game->free_temporary_until->format('d/m H:i') }}
                </div>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('games.show', $game) }}" class="dh-btn-primary flex-1 !py-2 text-center text-sm">
                    {{ $game->isCurrentlyFree() ? 'Detalhes' : 'Ver oferta' }}
                </a>

                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $game) }}" class="wishlist-form" data-game-id="{{ $game->id }}">
                        @csrf
                        <button
                            type="submit"
                            class="dh-btn-ghost !px-3 !py-2 wishlist-btn {{ $isInWishlist ? '!bg-amber-500 !border-amber-400 !text-white' : '' }}"
                            title="{{ $isInWishlist ? 'Remover da wishlist' : 'Adicionar à wishlist' }}"
                            data-in-wishlist="{{ $isInWishlist ? 'true' : 'false' }}"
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
                    <button type="button" onclick="showLoginPrompt()" class="dh-btn-ghost !px-3 !py-2" title="Faça login para adicionar à wishlist">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                @endauth
            </div>
        </div>
    </div>
</article>
