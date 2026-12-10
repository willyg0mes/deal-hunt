@props([
    'class' => '',
    'rounded' => 'rounded-lg',
])

<span {{ $attributes->merge(['class' => "dh-skeleton {$rounded} {$class}", 'aria-hidden' => 'true']) }}></span>
