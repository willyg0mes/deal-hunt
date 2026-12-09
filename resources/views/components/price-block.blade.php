@props(['game', 'size' => 'md'])

@php
    $priceClass = $size === 'lg' ? 'text-3xl' : ($size === 'sm' ? 'text-base' : 'text-lg');
    $oldClass = $size === 'lg' ? 'text-lg' : 'text-xs';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-2']) }}>
    @if($game->isCurrentlyFree())
        <span class="{{ $priceClass }} font-extrabold text-emerald-400 tracking-tight">Grátis</span>
        @if($game->isTemporarilyFreeActive())
            <span class="text-[10px] font-bold uppercase tracking-wider text-sky-400">Steam</span>
        @endif
    @else
        <span class="{{ $priceClass }} font-extrabold text-emerald-400 tracking-tight tabular-nums">
            <x-price :price="$game->sale_price" />
        </span>
        @if($game->normal_price > $game->sale_price)
            <span class="{{ $oldClass }} text-stone-500 line-through tabular-nums">
                <x-price :price="$game->normal_price" />
            </span>
        @endif
    @endif
</div>
