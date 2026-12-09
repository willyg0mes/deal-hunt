@props([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkLabel' => 'Ver todos',
    'live' => false,
])

<div {{ $attributes->merge(['class' => 'mb-4 flex items-end justify-between gap-3']) }}>
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white flex items-center gap-2">
            @if($live)
                <span class="dh-pulse-dot" aria-hidden="true"></span>
            @endif
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="mt-1 text-xs sm:text-sm text-stone-400">{{ $subtitle }}</p>
        @endif
    </div>
    @if($href)
        <a href="{{ $href }}" class="shrink-0 text-xs sm:text-sm font-semibold text-rose-300 hover:text-rose-200 transition">
            {{ $linkLabel }}
        </a>
    @endif
</div>
