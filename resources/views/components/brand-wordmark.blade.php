@props(['variant' => 'light'])

@php
    $deal = $variant === 'dark' ? '#1c1917' : '#ffffff';
    $hunt = $variant === 'dark' ? '#be123c' : '#fecdd3';
@endphp

<svg {{ $attributes->merge(['class' => 'h-6 w-auto', 'role' => 'img', 'aria-label' => 'DealHunt']) }} viewBox="0 0 168 28" fill="none" xmlns="http://www.w3.org/2000/svg">
    <title>DealHunt</title>
    <text x="0" y="21" font-family="Montserrat, system-ui, sans-serif" font-size="22" font-weight="800" letter-spacing="0.02em">
        <tspan fill="{{ $deal }}">Deal</tspan><tspan fill="{{ $hunt }}">Hunt</tspan>
    </text>
</svg>
