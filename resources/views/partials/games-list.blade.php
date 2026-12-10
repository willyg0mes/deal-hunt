@if($games->total() > 0)
    <div class="mb-4 flex items-center justify-between gap-2 text-sm" style="color: var(--dh-text-muted)">
        <span>
            <span class="font-semibold" style="color: var(--dh-text)">{{ $games->firstItem() }}–{{ $games->lastItem() }}</span>
            de
            <span class="font-semibold" style="color: var(--dh-text)">{{ $games->total() }}</span>
            jogos
        </span>
        <span class="hidden text-xs sm:inline">
            Página {{ $games->currentPage() }} / {{ $games->lastPage() }}
        </span>
    </div>
@endif

<div class="dh-stagger grid grid-cols-1 gap-4 min-[480px]:grid-cols-2 sm:gap-5 xl:grid-cols-3 2xl:grid-cols-4">
    @forelse($games as $game)
        <x-game-card :game="$game" />
    @empty
        <div class="dh-panel col-span-full px-6 py-16 text-center">
            <p class="mb-1 text-lg font-semibold" style="color: var(--dh-text)">Nenhum jogo encontrado</p>
            <p class="text-sm" style="color: var(--dh-text-muted)">Ajuste os filtros ou limpe a busca.</p>
        </div>
    @endforelse
</div>

@if($games->hasPages())
    {{ $games->appends(request()->query())->links('vendor.pagination.custom') }}
@endif
