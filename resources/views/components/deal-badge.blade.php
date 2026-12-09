@props(['game'])

@if($game->isTemporarilyFreeActive())
    <span {{ $attributes->merge(['class' => 'dh-badge-free-temp']) }}>Grátis agora</span>
@elseif($game->is_free_permanently)
    <span {{ $attributes->merge(['class' => 'dh-badge-free']) }}>Grátis</span>
@elseif($game->discount_percent > 0)
    <span {{ $attributes->merge(['class' => 'dh-badge-discount']) }}>-{{ $game->discount_percent }}%</span>
@endif
