@php
    $compact = $compact ?? false;
@endphp

<div class="dh-layout-switch {{ $compact ? 'dh-layout-switch--compact' : '' }}" role="group" aria-label="Modo de grade">
    <button type="button" data-catalog-mode="cozy" onclick="window.DealHuntCatalog?.set('cozy')" title="Conforto — cards maiores" aria-label="Grade confortável">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h7v7H4V5zm9 0h7v7h-7V5zM4 14h7v5H4v-5zm9 0h7v5h-7v-5z"/></svg>
        <span class="{{ $compact ? 'sr-only' : 'hidden sm:inline' }}">Conforto</span>
    </button>
    <button type="button" data-catalog-mode="grid" onclick="window.DealHuntCatalog?.set('grid')" title="Grade — mais colunas" aria-label="Grade densa">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/></svg>
        <span class="{{ $compact ? 'sr-only' : 'hidden sm:inline' }}">Grade</span>
    </button>
    <button type="button" data-catalog-mode="list" onclick="window.DealHuntCatalog?.set('list')" title="Lista — linhas horizontais" aria-label="Lista">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        <span class="{{ $compact ? 'sr-only' : 'hidden sm:inline' }}">Lista</span>
    </button>
</div>
