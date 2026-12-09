@if($games->total() > 0)
    <div class="mb-4 flex items-center justify-between gap-2 text-sm text-stone-400">
        <span>
            <span class="font-semibold text-white">{{ $games->firstItem() }}–{{ $games->lastItem() }}</span>
            de
            <span class="font-semibold text-white">{{ $games->total() }}</span>
            jogos
        </span>
        <span class="hidden text-xs text-stone-500 sm:inline">
            Página {{ $games->currentPage() }} / {{ $games->lastPage() }}
        </span>
    </div>
@endif

<div class="dh-stagger grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 xl:grid-cols-3 2xl:grid-cols-4">
    @forelse($games as $game)
        <x-game-card :game="$game" />
    @empty
        <div class="col-span-full rounded-2xl border border-rose-500/10 bg-stone-950/60 px-6 py-16 text-center">
            <p class="mb-1 text-lg font-semibold text-stone-200">Nenhum jogo encontrado</p>
            <p class="text-sm text-stone-400">Ajuste os filtros ou limpe a busca.</p>
        </div>
    @endforelse
</div>

@if($games->hasPages())
    <div class="mt-8 flex justify-center">
        {{ $games->appends(request()->query())->links('vendor.pagination.custom') }}
    </div>
@endif
