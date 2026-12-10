@if($games->total() > 0)
    <div class="mb-4 flex items-center justify-between gap-2 text-sm" style="color: var(--dh-text-muted)">
        <span>
            <span class="font-semibold" style="color: var(--dh-text)">{{ $games->firstItem() }}–{{ $games->lastItem() }}</span>
            de
            <span class="font-semibold" style="color: var(--dh-text)">{{ $games->total() }}</span>
            jogos
        </span>
        <div class="flex items-center gap-3">
            <span class="hidden text-xs sm:inline">
                Página {{ $games->currentPage() }} / {{ $games->lastPage() }}
            </span>
            @include('partials.catalog-layout-switcher', ['compact' => true])
        </div>
    </div>
@else
    <div class="mb-4 flex justify-end">
        @include('partials.catalog-layout-switcher', ['compact' => true])
    </div>
@endif

<div class="dh-stagger dh-catalog-grid dh-select-group">
    @forelse($games as $game)
        <x-game-card :game="$game" />
    @empty
        <div class="dh-panel dh-catalog-empty px-6 py-16 text-center">
            <p class="mb-1 text-lg font-semibold" style="color: var(--dh-text)">Nenhum jogo encontrado</p>
            <p class="text-sm" style="color: var(--dh-text-muted)">Ajuste os filtros ou limpe a busca.</p>
        </div>
    @endforelse
</div>

@if($games->hasPages())
    {{ $games->appends(request()->query())->links('vendor.pagination.custom') }}
@endif

<script>
    window.DealHuntCatalog?.apply();
    window.DealHuntHoverPreview?.bind();
</script>
