@extends('layouts.app')

@section('title', 'DealHunt — ofertas de jogos em tempo real')
@section('meta_description', 'Encontre as melhores ofertas de games na Steam, Epic e outras lojas. Wishlist, alertas e descontos atualizados no DealHunt.')
@section('canonical', route('home'))

@section('content')
<div class="w-full">
    <div class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 sm:py-8">

        @if($topGames->isNotEmpty())
        <section class="mb-8 sm:mb-10">
            <div class="hero-swiper-wrap relative">
                <div class="hero-stage relative overflow-hidden rounded-3xl">
                    <div class="swiper heroSwiper">
                        <div class="swiper-wrapper">
                            @foreach($topGames->take(10) as $index => $heroGame)
                            <div class="swiper-slide">
                                <a href="{{ route('games.show', $heroGame) }}" class="dh-hero group block rounded-none border-0">
                                    <div class="dh-img-shell is-loading absolute inset-0">
                                        @if($heroGame->prefersContainFit())
                                            <img
                                                src="{{ $heroGame->hero_image }}"
                                                alt=""
                                                aria-hidden="true"
                                                class="dh-hero-backdrop"
                                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                                decoding="async"
                                            />
                                        @endif
                                        <img
                                            src="{{ $heroGame->hero_image }}"
                                            @if($heroGame->hero_image_srcset) srcset="{{ $heroGame->hero_image_srcset }}" @endif
                                            sizes="(max-width: 1600px) 100vw, 1600px"
                                            alt="{{ $heroGame->title }}"
                                            class="dh-hero-foreground h-full w-full {{ $heroGame->heroObjectFitClass() }} transition duration-700 group-hover:scale-[1.015] group-hover:brightness-105"
                                            width="1920"
                                            height="620"
                                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                            decoding="async"
                                            fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                                            onload="this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
                                            onerror="this.onerror=null; this.removeAttribute('srcset'); this.src='{{ $heroGame->optimized_image }}'; this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
                                        />
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/55 to-black/25 sm:bg-gradient-to-r sm:from-black/90 sm:via-black/55 sm:to-black/20"></div>

                                    <div class="relative z-[1] flex h-full min-h-[inherit] flex-col justify-end gap-3 p-4 sm:gap-4 sm:p-8 lg:p-10 lg:max-w-[58%]">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if($heroGame->discount_percent > 0)
                                                <span class="rounded-md bg-emerald-500 px-2 py-1 text-[11px] font-extrabold text-white shadow sm:text-xs">-{{ $heroGame->discount_percent }}%</span>
                                            @endif
                                            <span class="rounded-md px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-white {{ $heroGame->store_color }}">{{ $heroGame->store_name }}</span>
                                        </div>

                                        <h1 class="text-xl font-extrabold leading-snug tracking-tight text-white sm:text-3xl lg:text-4xl line-clamp-2 sm:line-clamp-3">
                                            {{ $heroGame->title }}
                                        </h1>

                                        <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                                            <div class="min-w-0">
                                                @if($heroGame->isCurrentlyFree())
                                                    <p class="text-2xl font-extrabold text-emerald-300 sm:text-3xl">Grátis</p>
                                                @else
                                                    <div class="flex flex-wrap items-baseline gap-2">
                                                        <span class="text-2xl font-extrabold tabular-nums text-emerald-300 sm:text-4xl">
                                                            <x-price :price="$heroGame->sale_price" />
                                                        </span>
                                                        @if($heroGame->normal_price > $heroGame->sale_price)
                                                            <span class="text-xs text-white/50 line-through tabular-nums sm:text-sm">
                                                                <x-price :price="$heroGame->normal_price" />
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="inline-flex items-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-rose-900/40 transition group-hover:bg-rose-500 sm:px-5 sm:py-3">
                                                {{ $heroGame->isCurrentlyFree() ? 'Pegar agora' : 'Ver oferta' }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="dh-slide-progress dh-slide-progress--hero" data-progress="hero" aria-hidden="true"><span></span></div>
                </div>
                <div class="hero-pagination"></div>
                <button type="button" class="hero-nav hero-prev" aria-label="Anterior">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" class="hero-nav hero-next" aria-label="Próximo">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </section>
        @endif

        @if(isset($freeNowGames) && $freeNowGames->isNotEmpty())
        <section class="dh-free-now-section relative mb-8 sm:mb-10">
            <x-section-header
                class="relative z-0"
                title="Grátis agora na Steam"
                subtitle="Promoções temporárias — pegue antes que acabe"
                :href="route('games.free')"
                link-label="Ver grátis"
                :live="true"
            />
            <div class="dh-free-rail">
                @foreach($freeNowGames as $freeGame)
                <a href="{{ route('games.show', $freeGame) }}" class="dh-cover-zoom dh-card-lift group relative overflow-hidden rounded-2xl border border-sky-500/25 bg-stone-950">
                    <div class="dh-img-shell is-loading relative" style="aspect-ratio: 460 / 240;">
                        <img src="{{ $freeGame->optimized_image }}" alt="{{ $freeGame->title }}" class="absolute inset-0 h-full w-full {{ $freeGame->coverObjectFitClass() }}" loading="lazy" width="460" height="240" onload="this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');" onerror="this.onerror=null; this.src='{{ $freeGame->placeholderCoverUrl() }}'; this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');">
                        <div class="absolute inset-0 z-[1] dh-card-scrim"></div>
                        <span class="dh-badge-free-temp">Grátis agora</span>
                        <div class="absolute inset-x-0 bottom-0 z-[1] p-3">
                            <p class="line-clamp-2 text-sm font-bold text-white">{{ $freeGame->title }}</p>
                            <p class="mt-1 text-xs font-semibold text-emerald-300">Grátis · Steam</p>
                        </div>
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
                                <div class="featured-media dh-img-shell is-loading">
                                    <img
                                        src="{{ $game->optimized_image }}"
                                        alt="{{ $game->title }}"
                                        class="{{ $game->prefersContainFit() ? 'dh-fit-contain' : '' }}"
                                        width="460"
                                        height="215"
                                        loading="{{ $index < 4 ? 'eager' : 'lazy' }}"
                                        decoding="async"
                                        onload="this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
                                        onerror="this.onerror=null; this.src='{{ $game->placeholderCoverUrl() }}'; this.classList.add('is-ready'); this.parentElement.classList.remove('is-loading');"
                                    />
                                    <div class="featured-media-fade"></div>
                                    <span class="featured-badge-discount">-{{ $game->discount_percent }}%</span>
                                    <span class="featured-badge-store {{ $game->store_color }}">{{ $game->store_name }}</span>
                                    <div class="featured-overlay-meta">
                                        <h2>{{ $game->title }}</h2>
                                        <div class="featured-prices">
                                            <span class="featured-price"><x-price :price="$game->sale_price" /></span>
                                            @if($game->normal_price > $game->sale_price)
                                                <span class="featured-price-old"><x-price :price="$game->normal_price" /></span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="dh-slide-progress dh-slide-progress--featured" aria-hidden="true"><span></span></div>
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

        <div id="games-list" class="dh-catalog dh-catalog--grid w-full" data-catalog-root data-layout="grid">
            @include('partials.games-list', ['games' => $games])
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function keepAutoplayAlive(swiper) {
            if (!swiper?.autoplay) return;

            let allowRun = true;
            let pointerInside = false;
            const root = swiper.el;

            const kick = () => {
                if (!allowRun || document.hidden || pointerInside) return;
                try {
                    if (swiper.autoplay.paused) {
                        swiper.autoplay.resume();
                    }
                    if (!swiper.autoplay.running) {
                        swiper.autoplay.start();
                    }
                } catch (_) { /* ignore */ }
            };

            swiper.autoplay.start();

            // Só para quando sai de verdade da viewport (evita stop falso na troca de slide)
            if ('IntersectionObserver' in window && root) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        allowRun = entry.isIntersecting && entry.intersectionRatio > 0;
                        if (allowRun) kick();
                        else swiper.autoplay.stop();
                    });
                }, { threshold: 0, rootMargin: '0px' });
                io.observe(root);
            }

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) swiper.autoplay.stop();
                else kick();
            });

            // Após cada troca, garante que o ciclo segue (bug do Swiper com loop/pause)
            swiper.on('slideChangeTransitionEnd', kick);
            swiper.on('autoplayStop', () => {
                if (allowRun && !document.hidden && !pointerInside) {
                    requestAnimationFrame(kick);
                }
            });

            // Hover: pausa só enquanto o ponteiro está em cima; ao sair, retoma
            root?.addEventListener('pointerenter', () => {
                pointerInside = true;
                if (swiper.autoplay.running) swiper.autoplay.pause();
            });
            root?.addEventListener('pointerleave', () => {
                pointerInside = false;
                kick();
            });
        }

        function bindSlideProgress(swiper, resolveBar) {
            if (typeof resolveBar !== 'function') return;

            const scope = swiper.el?.closest?.('.hero-stage, .featured-swiper-wrap') || swiper.el;

            const setProgress = (ratio) => {
                const activeBar = resolveBar(swiper);
                const clamped = Math.min(1, Math.max(0, ratio));
                scope?.querySelectorAll?.('.dh-slide-progress > span')?.forEach((fill) => {
                    const isActive = activeBar && fill.parentElement === activeBar;
                    fill.style.transform = `scaleX(${isActive ? clamped : 0})`;
                });
            };

            swiper.on('autoplayTimeLeft', (_s, _time, percentage) => {
                setProgress(1 - percentage);
            });
            swiper.on('slideChangeTransitionStart', () => setProgress(0));
            swiper.on('autoplayStop', () => setProgress(0));
        }

        const heroEl = document.querySelector('.heroSwiper');
        if (heroEl) {
            const heroCount = heroEl.querySelectorAll('.swiper-slide:not(.swiper-slide-duplicate)').length
                || heroEl.querySelectorAll('.swiper-slide').length;
            const heroDelay = 5200;
            const hero = new Swiper('.heroSwiper', {
                slidesPerView: 1,
                loop: heroCount > 1,
                speed: reduce ? 0 : 650,
                allowTouchMove: true,
                autoplay: heroCount > 1 ? {
                    delay: heroDelay,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: false,
                    waitForTransition: true,
                } : false,
                pagination: {
                    el: '.hero-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.hero-next',
                    prevEl: '.hero-prev',
                },
            });
            if (heroCount > 1) {
                keepAutoplayAlive(hero);
                bindSlideProgress(hero, () => document.querySelector('[data-progress="hero"]'));
            }
        }

        const featuredEl = document.querySelector('.featuredSwiper');
        if (featuredEl) {
            const slideCount = featuredEl.querySelectorAll('.swiper-slide').length;
            const featuredDelay = 3800;
            const featured = new Swiper('.featuredSwiper', {
                slidesPerView: 1.15,
                centeredSlides: true,
                spaceBetween: 14,
                loop: slideCount >= 3,
                loopAdditionalSlides: 2,
                speed: reduce ? 0 : 700,
                grabCursor: true,
                watchSlidesProgress: true,
                observer: true,
                observeParents: true,
                autoplay: slideCount > 1 ? {
                    delay: featuredDelay,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: false,
                    waitForTransition: true,
                } : false,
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
            if (slideCount > 1) {
                keepAutoplayAlive(featured);
                bindSlideProgress(featured, (swiper) => {
                    const active = swiper.slides?.[swiper.activeIndex];
                    return active?.querySelector?.('.dh-slide-progress') || null;
                });
            }
        }
    });
</script>

<style>
.dh-hero {
    min-height: clamp(240px, 58vw, 380px);
    cursor: pointer;
    box-shadow: none !important;
}
@media (min-width: 640px) { .dh-hero { min-height: clamp(260px, 36vw, 400px); } }

.hero-stage {
    box-shadow: none;
    outline: 2px solid transparent;
    outline-offset: 2px;
    transition: outline-color 0.25s ease;
}
.hero-stage:has(.dh-hero:hover) {
    outline-color: #66c0f4;
}

.hero-swiper-wrap { position: relative; }
.hero-stage .heroSwiper { overflow: hidden; }

.hero-pagination {
    display: flex; justify-content: center; gap: 0.35rem; margin-top: 0.75rem;
}
.hero-pagination .swiper-pagination-bullet {
    width: 0.5rem; height: 0.5rem; background: #78716c; opacity: 0.45;
    transition: width 0.35s ease, opacity 0.35s ease, background 0.35s ease, border-radius 0.35s ease;
}
.hero-pagination .swiper-pagination-bullet-active {
    width: 1.35rem; border-radius: 9999px; background: #c91845; opacity: 1;
}
.hero-nav {
    position: absolute; top: 42%; z-index: 10; display: none;
    align-items: center; justify-content: center;
    width: 2.6rem; height: 2.6rem; border-radius: 9999px;
    border: 1px solid rgba(255,255,255,0.2);
    background: rgba(0,0,0,0.45); color: #fff;
    backdrop-filter: blur(6px);
}
.hero-prev { left: 0.5rem; }
.hero-next { right: 0.5rem; }
@media (min-width: 640px) { .hero-nav { display: flex; } }

.featured-swiper-wrap { overflow: hidden; padding-bottom: 0.25rem; }
.featuredSwiper { overflow: visible; padding: 1.25rem 0 1.5rem; }
.featured-slide {
    height: auto;
    transition: transform 0.7s var(--dh-ease, cubic-bezier(0.16,1,0.3,1)),
                opacity 0.7s var(--dh-ease, cubic-bezier(0.16,1,0.3,1));
    opacity: 0.42;
    transform: scale(0.88);
    filter: saturate(0.7) brightness(0.85);
}
.swiper-slide-prev, .swiper-slide-next,
.swiper-slide-duplicate-prev, .swiper-slide-duplicate-next {
    opacity: 0.62; transform: scale(0.93); filter: saturate(0.82) brightness(0.9);
}
.swiper-slide-active, .swiper-slide-duplicate-active {
    opacity: 1; transform: scale(1.06); z-index: 3; filter: none;
}
.featured-card {
    display: block; position: relative; overflow: hidden; border-radius: 1rem;
    border: 1px solid var(--dh-border);
    background: #120c0e;
    box-shadow: 0 12px 30px rgba(42, 20, 24, 0.14);
    transition: box-shadow 0.35s ease, border-color 0.35s ease, transform 0.35s var(--dh-ease, cubic-bezier(0.16,1,0.3,1)), filter 0.35s ease, opacity 0.35s ease;
    text-decoration: none;
    cursor: pointer;
}
.dark .featured-card { box-shadow: 0 12px 30px rgba(0,0,0,0.4); }
.swiper-slide-active .featured-card,
.swiper-slide-duplicate-active .featured-card {
    border-color: rgba(102, 192, 244, 0.55);
    box-shadow: 0 24px 52px rgba(0,0,0,0.5), 0 0 0 2px rgba(102, 192, 244, 0.35);
}
.featured-card:hover {
    transform: translateY(-4px) scale(1.02);
    border-color: transparent;
    box-shadow: 0 0 0 2px #66c0f4, 0 22px 48px rgba(0,0,0,0.5);
    z-index: 5;
}
.featured-media {
    position: relative; width: 100%; aspect-ratio: 460 / 260;
    background: #111; overflow: hidden;
}
.featured-media img {
    display: block; width: 100%; height: 100%;
    object-fit: cover; object-position: center;
    transition: transform 0.8s var(--dh-ease, cubic-bezier(0.16,1,0.3,1));
}
.featured-media img.dh-fit-contain {
    object-fit: contain;
    object-position: center;
}
.featured-card:hover .featured-media img { transform: scale(1.05); }
.featured-media-fade {
    position: absolute; inset: 0;
    background:
        linear-gradient(180deg, rgba(0,0,0,0.2) 0%, transparent 30%),
        linear-gradient(0deg, rgba(8,4,6,0.92) 0%, rgba(8,4,6,0.45) 42%, transparent 70%);
    pointer-events: none;
}
.featured-badge-discount {
    position: absolute; top: 0.55rem; left: 0.55rem; z-index: 2;
    background: #059669; color: #fff; font-size: 0.7rem; font-weight: 800;
    padding: 0.2rem 0.5rem; border-radius: 0.4rem;
}
.featured-badge-store {
    position: absolute; top: 0.55rem; right: 0.55rem; z-index: 2;
    color: #fff; font-size: 0.62rem; font-weight: 700;
    letter-spacing: 0.04em; text-transform: uppercase;
    padding: 0.2rem 0.45rem; border-radius: 0.35rem;
}
.featured-overlay-meta {
    position: absolute; inset-x: 0; bottom: 0; z-index: 2;
    padding: 0.85rem 0.95rem 1rem;
}
.featured-overlay-meta h2 {
    margin: 0; color: #fff; font-size: 0.95rem; font-weight: 800;
    line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
    text-shadow: 0 1px 8px rgba(0,0,0,0.55);
}
.featured-prices { margin-top: 0.4rem; display: flex; align-items: baseline; gap: 0.5rem; }
.featured-price { color: #6ee7b7; font-size: 1.1rem; font-weight: 800; }
.featured-price-old { color: rgba(255,255,255,0.45); font-size: 0.75rem; text-decoration: line-through; }
.featured-nav {
    position: absolute; top: 42%; z-index: 20; display: none;
    align-items: center; justify-content: center;
    width: 2.6rem; height: 2.6rem; border-radius: 9999px;
    border: 1px solid var(--dh-border-strong);
    background: color-mix(in srgb, var(--dh-bg-panel) 92%, transparent); color: var(--dh-text);
    backdrop-filter: blur(6px);
    transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
}
.featured-nav:hover { background: rgba(159, 18, 57, 0.92); color: #fff; transform: scale(1.05); }
.featured-prev { left: 0; }
.featured-next { right: 0; }
@media (min-width: 640px) { .featured-nav { display: flex; } }
.featured-pagination { display: flex; justify-content: center; gap: 0.35rem; margin-top: 0.25rem; }
.featured-pagination .swiper-pagination-bullet {
    width: 0.5rem; height: 0.5rem; background: #78716c; opacity: 0.45;
    transition: width 0.35s ease, opacity 0.35s ease, background 0.35s ease, border-radius 0.35s ease;
}
.featured-pagination .swiper-pagination-bullet-active {
    width: 1.35rem; border-radius: 9999px; background: #c91845; opacity: 1;
}
@media (prefers-reduced-motion: reduce) {
    .featured-slide, .featured-media img, .featured-nav, .dh-hero img, .hero-nav { transition: none !important; transform: none !important; }
}
</style>
@endsection
