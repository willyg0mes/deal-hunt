@php
    $count = $count ?? 8;
@endphp

<div class="dh-catalog-skeleton" role="status" aria-live="polite" aria-label="Carregando ofertas">
    <div class="mb-4 flex items-center justify-between gap-2">
        <x-skeleton class="h-4 w-36" />
        <x-skeleton class="h-4 w-20" />
    </div>
    <div class="dh-catalog-grid">
        @for($i = 0; $i < $count; $i++)
            <div class="dh-skeleton-card overflow-hidden rounded-2xl border" style="border-color: var(--dh-border); background: var(--dh-card)">
                <x-skeleton class="block w-full !rounded-none" style="aspect-ratio: 460 / 270;" />
                <div class="space-y-2 p-3">
                    <x-skeleton class="h-3.5 w-[82%]" />
                    <x-skeleton class="h-3 w-[48%]" />
                    <div class="flex items-center justify-between pt-1">
                        <x-skeleton class="h-5 w-20" />
                        <x-skeleton class="h-8 w-14 !rounded-lg" />
                    </div>
                </div>
            </div>
        @endfor
    </div>
    <span class="sr-only">Carregando resultados…</span>
</div>
