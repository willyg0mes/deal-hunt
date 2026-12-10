@extends('layouts.app')

@section('title', 'DealHunt — ofertas de jogos em tempo real')
@section('meta_description', 'Encontre as melhores ofertas de games na Steam, Epic e outras lojas. Wishlist, alertas e descontos atualizados no DealHunt.')
@section('canonical', route('home'))

@section('content')
<div class="w-full">
    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 sm:py-8">

        @if(isset($freeNowGames) && $freeNowGames->isNotEmpty())
        <section class="mb-8 sm:mb-10">
            <x-section-header
                title="Grátis agora na Steam"
                subtitle="Promoções temporárias — pegue antes que acabe"
                :href="route('games.free')"
                link-label="Ver grátis"
                :live="true"
            />
            <div class="dh-stagger grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach($freeNowGames as $freeGame)
                <a href="{{ route('games.show', $freeGame) }}" class="dh-reveal dh-card-lift dh-cover-zoom group overflow-hidden rounded-2xl border border-sky-500/30" style="background: var(--dh-card)">
                    <div class="relative game-cover bg-stone-900">
                        <img src="{{ $freeGame->optimized_image }}" alt="{{ $freeGame->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy" width="460" height="215" onerror="this.onerror=null; this.src='{{ $freeGame->placeholderCoverUrl() }}';">
                        <span class="dh-badge-free-temp">Grátis agora</span>
                    </div>
                    <div class="p-3">
                        <p class="line-clamp-2 text-sm font-semibold transition group-hover:text-sky-600 dark:group-hover:text-sky-300" style="color: var(--dh-text)">{{ $freeGame->title }}</p>
                        <p class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">Grátis · Steam</p>
                    </div>
                </a>
                @endforeach
            </div>
        </section>
        @endif

        @if($topGames->isNotEmpty())
        <section class="mb-8 sm:mb-10">
            <x-section-header
                title="Em destaque"
                subtitle="Maiores descontos do momento"
                :live="true"
            />

            <div class="featured-swiper-wrap relative px-0 sm:px-8">
                <div class="swiper featuredSwiper">
                    <div class="swiper-wrapper">
                        @foreach($topGames as $index => $game)
                        <div class="swiper-slide featured-slide">
                            <a href="{{ route('games.show', $game) }}" class="featured-card group">
                                <div class="featured-media">
                                    <img
                                        src="{{ $game->optimized_image }}"
                                        alt="{{ $game->title }}"
                                        width="460"
                                        height="215"
                                        loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                                        decoding="async"
                                        onerror="this.onerror=null; this.src='{{ $game->placeholderCoverUrl() }}';"
                                    />
                                    <div class="featured-media-fade"></div>
                                    <span class="featured-badge-discount">-{{ $game->discount_percent }}%</span>
                                    <span class="featured-badge-store {{ $game->store_color }}">{{ $game->store_name }}</span>
                                </div>
                                <div class="featured-card-body">
                                    <h2>{{ $game->title }}</h2>
                                    <div class="featured-prices">
                                        <span class="featured-price"><x-price :price="$game->sale_price" /></span>
                                        @if($game->normal_price > $game->sale_price)
                                            <span class="featured-price-old"><x-price :price="$game->normal_price" /></span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>

                <button type="button" class="featured-nav featured-prev" aria-label="Anterior">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" class="featured-nav featured-next" aria-label="Próximo">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                <div class="featured-pagination"></div>
            </div>
        </section>
        @endif

        @include('partials.games-filters', [
            'ajax' => true,
            'stores' => $storeNames,
            'categories' => $categories,
            'showFree' => true,
            'showDiscount' => true,
            'showPrice' => true,
        ])

        <div id="games-list" class="w-full">
            @include('partials.games-list', ['games' => $games])
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.querySelector('.featuredSwiper');
        if (!el || typeof Swiper === 'undefined') return;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        new Swiper('.featuredSwiper', {
            slidesPerView: 1.15,
            centeredSlides: true,
            spaceBetween: 14,
            loop: {{ $topGames->count() >= 5 ? 'true' : 'false' }},
            speed: reduce ? 0 : 700,
            grabCursor: true,
            watchSlidesProgress: true,
            autoplay: reduce ? false : {
                delay: 4200,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                nextEl: '.featured-next',
                prevEl: '.featured-prev',
            },
            pagination: {
                el: '.featured-pagination',
                clickable: true,
            },
            breakpoints: {
                640:  { slidesPerView: 2.1, spaceBetween: 18 },
                900:  { slidesPerView: 2.6, spaceBetween: 20 },
                1200: { slidesPerView: 3.15, spaceBetween: 22 },
            },
        });
    });
</script>

<style>
.featured-swiper-wrap { overflow: hidden; padding-bottom: 0.25rem; }
.featuredSwiper { overflow: visible; padding: 1.25rem 0 1.5rem; }
.featured-slide {
    height: auto;
    transition: transform 0.7s var(--dh-ease, cubic-bezier(0.16,1,0.3,1)),
                opacity 0.7s var(--dh-ease, cubic-bezier(0.16,1,0.3,1));
    opacity: 0.55;
    transform: scale(0.9);
}
.swiper-slide-prev, .swiper-slide-next,
.swiper-slide-duplicate-prev, .swiper-slide-duplicate-next {
    opacity: 0.78; transform: scale(0.95);
}
.swiper-slide-active, .swiper-slide-duplicate-active {
    opacity: 1; transform: scale(1.05); z-index: 3;
}
.featured-card {
    display: block; overflow: hidden; border-radius: 1rem;
    border: 1px solid var(--dh-border);
    background: var(--dh-card);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    transition: box-shadow 0.5s ease, border-color 0.5s ease;
    text-decoration: none;
}
.dark .featured-card { box-shadow: 0 12px 30px rgba(0,0,0,0.4); }
.swiper-slide-active .featured-card,
.swiper-slide-duplicate-active .featured-card {
    border-color: rgba(225, 29, 72, 0.45);
    box-shadow: 0 22px 48px rgba(0,0,0,0.55), 0 0 0 1px rgba(225, 29, 72, 0.25);
}
.featured-media {
    position: relative; width: 100%; aspect-ratio: 460 / 215;
    background: #111; overflow: hidden;
}
.featured-media img {
    display: block; width: 100%; height: 100%;
    object-fit: cover; object-position: center;
    transition: transform 0.8s var(--dh-ease, cubic-bezier(0.16,1,0.3,1));
}
.featured-card:hover .featured-media img { transform: scale(1.05); }
.featured-media-fade {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 55%);
    pointer-events: none;
}
.featured-badge-discount {
    position: absolute; top: 0.5rem; left: 0.5rem;
    background: #059669; color: #fff; font-size: 0.7rem; font-weight: 800;
    padding: 0.2rem 0.5rem; border-radius: 0.4rem;
}
.featured-badge-store {
    position: absolute; top: 0.5rem; right: 0.5rem;
    color: #fff; font-size: 0.62rem; font-weight: 700;
    letter-spacing: 0.04em; text-transform: uppercase;
    padding: 0.2rem 0.45rem; border-radius: 0.35rem;
}
.featured-card-body { padding: 0.75rem 0.9rem 0.9rem; }
.featured-card-body h2 {
    margin: 0; color: var(--dh-text); font-size: 0.95rem; font-weight: 700;
    line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden; min-height: 2.5rem;
}
.featured-prices { margin-top: 0.4rem; display: flex; align-items: baseline; gap: 0.5rem; }
.featured-price { color: var(--dh-success); font-size: 1.05rem; font-weight: 800; }
.featured-price-old { color: var(--dh-text-muted); font-size: 0.75rem; text-decoration: line-through; }
.featured-nav {
    position: absolute; top: 42%; z-index: 20; display: none;
    align-items: center; justify-content: center;
    width: 2.6rem; height: 2.6rem; border-radius: 9999px;
    border: 1px solid var(--dh-border-strong);
    background: color-mix(in srgb, var(--dh-bg-panel) 92%, transparent); color: var(--dh-text);
    backdrop-filter: blur(6px);
    transition: background 0.2s ease, transform 0.2s ease;
}
.featured-nav:hover { background: rgba(225, 29, 72, 0.95); transform: scale(1.05); }
.featured-prev { left: 0; }
.featured-next { right: 0; }
@media (min-width: 640px) { .featured-nav { display: flex; } }
.featured-pagination { display: flex; justify-content: center; gap: 0.35rem; margin-top: 0.25rem; }
.featured-pagination .swiper-pagination-bullet {
    width: 0.5rem; height: 0.5rem; background: #78716c; opacity: 0.45;
    transition: width 0.35s ease, opacity 0.35s ease, background 0.35s ease, border-radius 0.35s ease;
}
.featured-pagination .swiper-pagination-bullet-active {
    width: 1.35rem; border-radius: 9999px; background: #e11d48; opacity: 1;
}
@media (prefers-reduced-motion: reduce) {
    .featured-slide, .featured-media img, .featured-nav { transition: none !important; transform: none !important; }
}
[x-cloak] { display: none !important; }
</style>
@endsection
