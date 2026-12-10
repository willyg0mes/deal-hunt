{{--
  Filtros unificados do catálogo.
  Props:
    - $action (string): rota do form GET
    - $stores (iterable): nomes de lojas
    - $categories (iterable)
    - $ajax (bool): true = Alpine live na home; false = form tradicional
    - $showFree (bool): checkbox "só grátis"
    - $showDiscount (bool): min_discount
    - $showPrice (bool): min/max price
--}}
@php
    $ajax = $ajax ?? false;
    $showFree = $showFree ?? true;
    $showDiscount = $showDiscount ?? true;
    $showPrice = $showPrice ?? true;
    $stores = $stores ?? ($storeNames ?? collect());
    $inputClass = 'dh-input';
    $labelClass = 'mb-1 block text-xs font-medium text-stone-500 dark:text-stone-400';
@endphp

@if($ajax)
<div
    x-data="{
        search: @js(request('search', '')),
        store: @js(request('store', '')),
        category: @js(request('category', '')),
        min_discount: @js(request('min_discount', '')),
        min_price: @js(request('min_price', '')),
        max_price: @js(request('max_price', '')),
        sort: @js(request('sort', 'discount_desc')),
        free: @js(request('free') === '1'),
        loading: false,
        openAdvanced: {{ request()->hasAny(['min_price', 'max_price', 'min_discount']) ? 'true' : 'false' }},
        updateFilters() {
            this.loading = true;
            const el = document.getElementById('games-list');
            const skeleton = document.getElementById('catalog-skeleton-template');
            if (el && skeleton) {
                el.innerHTML = skeleton.innerHTML;
                window.DealHuntCatalog?.apply();
            }
            const params = new URLSearchParams();
            if (this.search) params.set('search', this.search);
            if (this.store) params.set('store', this.store);
            if (this.category) params.set('category', this.category);
            if (this.min_discount !== '' && this.min_discount !== null) params.set('min_discount', this.min_discount);
            if (this.min_price !== '' && this.min_price !== null) params.set('min_price', this.min_price);
            if (this.max_price !== '' && this.max_price !== null) params.set('max_price', this.max_price);
            if (this.sort && this.sort !== 'discount_desc') params.set('sort', this.sort);
            if (this.free) params.set('free', '1');
            const qs = params.toString();
            const url = qs ? `/?${qs}` : '/';
            history.replaceState({}, '', url);
            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
            })
            .then(r => r.text())
            .then(html => {
                const list = document.getElementById('games-list');
                if (list) list.innerHTML = html;
                window.DealHuntCatalog?.apply();
                window.DealHuntImages?.hydrate(list || document);
                window.DealHuntHoverPreview?.bind(list || document);
                this.loading = false;
            })
            .catch(() => { this.loading = false; });
        },
        clearFilters() {
            this.search = '';
            this.store = '';
            this.category = '';
            this.min_discount = '';
            this.min_price = '';
            this.max_price = '';
            this.sort = 'discount_desc';
            this.free = false;
            this.updateFilters();
        }
    }"
    class="mb-6"
>
    <div class="dh-sticky-search">
        <div class="flex flex-wrap items-center gap-2">
            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 opacity-50" style="color: var(--dh-text-muted)" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input
                    x-model="search"
                    @input.debounce.300="updateFilters()"
                    type="search"
                    enterkeyhint="search"
                    placeholder="Buscar jogo, loja ou Steam AppID…"
                    class="{{ $inputClass }} !pl-10"
                    aria-label="Buscar ofertas"
                />
            </div>
            <select x-model="sort" @change="updateFilters()" class="{{ $inputClass }} w-full min-[420px]:w-auto min-[420px]:min-w-[10.5rem]" aria-label="Ordenar">
                <option value="discount_desc">Maior desconto</option>
                <option value="price_asc">Menor preço</option>
                <option value="price_desc">Maior preço</option>
                <option value="title_asc">Nome A–Z</option>
                <option value="newest">Mais recentes</option>
            </select>
            @include('partials.catalog-layout-switcher')
        </div>
    </div>

    <div class="dh-panel p-4 sm:p-5">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight" style="color: var(--dh-text)">Explorar ofertas</h2>
                <p class="mt-0.5 text-xs" style="color: var(--dh-text-muted)">Filtre por loja, categoria e faixa de preço</p>
            </div>
            <button type="button" @click="clearFilters()" class="text-xs underline-offset-2 hover:underline" style="color: var(--dh-text-muted)">
                Limpar filtros
            </button>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label class="{{ $labelClass }}">Categoria</label>
                <select x-model="category" @change="updateFilters()" class="{{ $inputClass }}">
                    <option value="">Todas</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="{{ $labelClass }}">Loja</label>
                <select x-model="store" @change="updateFilters()" class="{{ $inputClass }}">
                    <option value="">Todas</option>
                    @foreach($stores as $storeName)
                        <option value="{{ $storeName }}">{{ $storeName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <label class="inline-flex min-h-11 w-full cursor-pointer select-none items-center gap-2 rounded-xl border px-3 text-sm" style="border-color: var(--dh-border); color: var(--dh-text)">
                    <input type="checkbox" x-model="free" @change="updateFilters()" class="rounded border-stone-500 text-rose-600 focus:ring-rose-500" />
                    Só grátis
                </label>
            </div>
            <div class="flex items-end">
                <button type="button" @click="openAdvanced = !openAdvanced" class="dh-btn-ghost w-full !min-h-11 text-xs sm:text-sm">
                    <span x-text="openAdvanced ? 'Ocultar preço/desconto' : 'Preço e desconto'"></span>
                </button>
            </div>
        </div>

        <div x-show="openAdvanced" x-cloak class="mt-4 grid grid-cols-1 gap-3 border-t pt-4 sm:grid-cols-3" style="border-color: var(--dh-border)">
            @if($showDiscount)
            <div>
                <label class="{{ $labelClass }}">Desconto mín. (%)</label>
                <input x-model="min_discount" @input.debounce.400="updateFilters()" type="number" min="0" max="100" placeholder="ex: 50" class="{{ $inputClass }}" />
            </div>
            @endif
            @if($showPrice)
            <div>
                <label class="{{ $labelClass }}">Preço mín.</label>
                <input x-model="min_price" @input.debounce.400="updateFilters()" type="number" min="0" step="0.01" placeholder="0" class="{{ $inputClass }}" />
            </div>
            <div>
                <label class="{{ $labelClass }}">Preço máx.</label>
                <input x-model="max_price" @input.debounce.400="updateFilters()" type="number" min="0" step="0.01" placeholder="100" class="{{ $inputClass }}" />
            </div>
            @endif
        </div>

        <p x-show="loading" x-cloak class="mt-3 text-center text-xs" style="color: var(--dh-text-muted)">Atualizando resultados…</p>
    </div>

    <template id="catalog-skeleton-template">
        @include('partials.catalog-skeleton', ['count' => 8])
    </template>
</div>
@else
<form method="GET" action="{{ $action }}" class="dh-panel mb-6 p-4 sm:p-5">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold tracking-tight" style="color: var(--dh-text)">Filtros</h2>
            <p class="mt-0.5 text-xs" style="color: var(--dh-text-muted)">Refine a busca e alterne a grade</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @include('partials.catalog-layout-switcher')
            @if(request()->hasAny(\App\Support\GameCatalogQuery::filterKeys()))
                <a href="{{ $action }}" class="text-xs underline-offset-2 hover:underline" style="color: var(--dh-text-muted)">Limpar filtros</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="sm:col-span-2">
            <label for="search" class="{{ $labelClass }}">Buscar</label>
            <input type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Nome do jogo..." class="{{ $inputClass }}" />
        </div>
        <div>
            <label for="category" class="{{ $labelClass }}">Categoria</label>
            <select id="category" name="category" class="{{ $inputClass }}">
                <option value="">Todas</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') == $category->slug || request('category') == $category->name)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="store" class="{{ $labelClass }}">Loja</label>
            <select id="store" name="store" class="{{ $inputClass }}">
                <option value="">Todas</option>
                @foreach($stores as $storeName)
                    <option value="{{ $storeName }}" @selected(request('store') == $storeName)>{{ $storeName }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @if($showDiscount)
        <div>
            <label for="min_discount" class="{{ $labelClass }}">Desconto mín. (%)</label>
            <input type="number" id="min_discount" name="min_discount" min="0" max="100" value="{{ request('min_discount') }}" placeholder="ex: 50" class="{{ $inputClass }}" />
        </div>
        @endif
        @if($showPrice)
        <div>
            <label for="min_price" class="{{ $labelClass }}">Preço mín.</label>
            <input type="number" id="min_price" name="min_price" min="0" step="0.01" value="{{ request('min_price') }}" placeholder="0" class="{{ $inputClass }}" />
        </div>
        <div>
            <label for="max_price" class="{{ $labelClass }}">Preço máx.</label>
            <input type="number" id="max_price" name="max_price" min="0" step="0.01" value="{{ request('max_price') }}" placeholder="100" class="{{ $inputClass }}" />
        </div>
        @endif
        <div>
            <label for="sort" class="{{ $labelClass }}">Ordenar</label>
            <select id="sort" name="sort" class="{{ $inputClass }}">
                <option value="discount_desc" @selected(request('sort', 'discount_desc') === 'discount_desc')>Maior desconto</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Menor preço</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Maior preço</option>
                <option value="title_asc" @selected(request('sort') === 'title_asc')>Nome A–Z</option>
                <option value="newest" @selected(request('sort') === 'newest')>Mais recentes</option>
            </select>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        @if($showFree)
        <label class="inline-flex items-center gap-2 text-sm text-gray-300 cursor-pointer select-none">
            <input type="checkbox" name="free" value="1" @checked(request('free') === '1') class="rounded border-gray-600 bg-gray-800 text-red-600 focus:ring-red-500" />
            Só grátis
        </label>
        @endif
        <button type="submit" class="dh-btn-primary ml-auto !px-5 !py-2">
            Aplicar filtros
        </button>
    </div>
</form>
@endif
