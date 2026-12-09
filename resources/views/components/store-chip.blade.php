@props(['game'])

<span {{ $attributes->merge(['class' => 'dh-chip '.$game->store_color]) }}>
    {{ $game->store_name }}
</span>
