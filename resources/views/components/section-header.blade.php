@props([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkLabel' => 'Ver todos',
    'live' => false,
])

<div {{ $attributes->merge(['class' => 'mb-4 flex items-end justify-between gap-3']) }}>
    <div>
        <h2 class="flex items-center gap-2 text-xl font-extrabold tracking-tight sm:text-2xl" style="color: var(--dh-text)">
            @if($live)
                <span class="dh-pulse-dot" aria-hidden="true"></span>
            @endif
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="mt-1 text-xs sm:text-sm" style="color: var(--dh-text-muted)">{{ $subtitle }}</p>
        @endif
    </div>
    @if($href)
        <a href="{{ $href }}" class="shrink-0 text-xs font-semibold text-rose-600 transition hover:text-rose-500 sm:text-sm dark:text-rose-300 dark:hover:text-rose-200">
            {{ $linkLabel }}
        </a>
    @endif
</div>
