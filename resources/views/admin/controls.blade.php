@extends('admin.layout')

@section('title', 'Operações')
@section('header', 'Operações')
@section('description', 'Monitoramento das rotinas automáticas — execução manual só em emergência')

@section('content')
<div id="notification-container" class="fixed top-4 right-4 z-50 max-w-lg space-y-3"></div>

<div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">
    <div class="admin-card rounded-xl border border-rose-500/15 p-4">
        <p class="text-xs text-stone-500">Jogos ativos</p>
        <p class="mt-1 text-2xl font-bold tabular-nums text-white">{{ number_format($stats['active_games'] ?? 0) }}</p>
    </div>
    <div class="admin-card rounded-xl border border-sky-500/20 p-4">
        <p class="text-xs text-stone-500">Free temp Steam</p>
        <p class="mt-1 text-2xl font-bold tabular-nums text-sky-400">{{ number_format($stats['free_temporary'] ?? 0) }}</p>
    </div>
    <div class="admin-card rounded-xl border border-amber-500/20 p-4">
        <p class="text-xs text-stone-500">Loja sem nome</p>
        <p class="mt-1 text-2xl font-bold tabular-nums text-amber-300">{{ number_format($stats['unknown_stores'] ?? 0) }}</p>
    </div>
    <div class="admin-card rounded-xl border border-emerald-500/20 p-4">
        <p class="text-xs text-stone-500">Rotinas OK</p>
        <p class="mt-1 text-2xl font-bold tabular-nums text-emerald-400">{{ $stats['routines_ok'] ?? 0 }}/{{ count($routines) }}</p>
    </div>
</div>

<div class="admin-card mb-6 p-4 sm:p-6">
    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h3 class="text-lg font-semibold text-white">Rotinas agendadas</h3>
            <p class="mt-1 text-sm text-stone-400">O sistema roda sozinho. Acompanhe o último status aqui.</p>
        </div>
        <button type="button" id="normalize-stores-btn" class="rounded-lg border border-amber-500/30 px-3 py-2 text-sm text-amber-200 hover:bg-amber-950/40">
            Normalizar lojas agora
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-xs uppercase tracking-wide text-stone-500">
                <tr class="border-b border-rose-500/15">
                    <th class="px-3 py-3 font-semibold">Rotina</th>
                    <th class="px-3 py-3 font-semibold">Cadência</th>
                    <th class="px-3 py-3 font-semibold">Última execução</th>
                    <th class="px-3 py-3 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-rose-500/10">
                @foreach($routines as $routine)
                    <tr>
                        <td class="px-3 py-3">
                            <p class="font-medium text-white">{{ $routine['label'] }}</p>
                            <p class="text-xs text-stone-500 font-mono">{{ $routine['command'] }}</p>
                        </td>
                        <td class="px-3 py-3 text-stone-300">{{ $routine['cadence'] }}</td>
                        <td class="px-3 py-3 text-stone-300">{{ $routine['last_run'] ?? '—' }}</td>
                        <td class="px-3 py-3">
                            @if(($routine['health'] ?? 'unknown') === 'ok')
                                <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-300">Saudável</span>
                            @elseif(($routine['health'] ?? '') === 'stale')
                                <span class="rounded-full bg-amber-500/15 px-2.5 py-1 text-xs font-semibold text-amber-300">Atrasada</span>
                            @else
                                <span class="rounded-full bg-stone-500/20 px-2.5 py-1 text-xs font-semibold text-stone-300">Sem dado</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<details class="admin-card mb-6 p-4 sm:p-6 group">
    <summary class="cursor-pointer list-none">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-semibold text-white">Execução de emergência</h3>
                <p class="mt-1 text-sm text-stone-400">Use só se uma rotina falhar. Preferência: deixar o agendador trabalhar.</p>
            </div>
            <span class="text-xs font-semibold uppercase tracking-wide text-rose-300 group-open:hidden">Abrir</span>
            <span class="hidden text-xs font-semibold uppercase tracking-wide text-rose-300 group-open:inline">Fechar</span>
        </div>
    </summary>

    <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="rounded-xl border border-rose-500/15 bg-stone-950/40 p-4">
            <h4 class="font-semibold text-white">Buscar deals (CheapShark)</h4>
            <p class="mt-1 text-sm text-stone-400">Disparo manual do fetch diário.</p>
            <form id="fetchDealsForm" method="POST" action="{{ route('admin.fetch-deals') }}" class="mt-3 flex flex-wrap items-end gap-2">
                @csrf
                <div>
                    <label class="mb-1 block text-xs text-stone-500">Limite</label>
                    <input type="number" name="limit" value="200" min="50" max="3000" class="w-28 rounded-lg border border-rose-500/20 bg-stone-900 px-3 py-2 text-sm text-white">
                </div>
                <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">Executar</button>
            </form>
        </div>

        <div class="rounded-xl border border-sky-500/20 bg-stone-950/40 p-4">
            <h4 class="font-semibold text-white">Sync Steam free</h4>
            <p class="mt-1 text-sm text-stone-400">Atualiza free temporário BR.</p>
            <div class="mt-3 flex flex-wrap items-center gap-3">
                <button type="button" id="sync-steam-free-btn" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-500">Sync agora</button>
                <label class="inline-flex items-center gap-2 text-sm text-stone-300">
                    <input type="checkbox" id="sync-steam-catalog" class="rounded border-stone-600 text-sky-600 focus:ring-sky-500">
                    Incluir catálogo AppID
                </label>
                <span id="sync-steam-status" class="text-sm text-stone-500"></span>
            </div>
        </div>

        <div class="rounded-xl border border-stone-500/20 bg-stone-950/40 p-4">
            <h4 class="font-semibold text-white">Limpar deals expirados</h4>
            <p class="mt-1 text-sm text-stone-400">Espelha a rotina diária das 02:00.</p>
            <form id="cleanupForm" method="POST" action="{{ route('admin.cleanup.remove') }}" class="mt-3">
                @csrf
                <button type="submit" class="rounded-lg border border-stone-500/40 px-4 py-2 text-sm font-semibold text-stone-200 hover:bg-stone-800">Limpar agora</button>
            </form>
        </div>

        <div class="rounded-xl border border-violet-500/20 bg-stone-950/40 p-4">
            <h4 class="font-semibold text-white">Coleta semanal completa</h4>
            <p class="mt-1 text-sm text-stone-400">Pode demorar vários minutos.</p>
            <form id="collectDealsForm" method="POST" action="{{ route('admin.fetch-deals') }}" class="mt-3">
                @csrf
                <input type="hidden" name="unlimited" value="true">
                <button type="submit" class="rounded-lg border border-violet-500/40 px-4 py-2 text-sm font-semibold text-violet-200 hover:bg-violet-950/40">Rodar coleta completa</button>
            </form>
        </div>
    </div>
</details>

<script>
(() => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const toast = (msg, ok = true) => {
        const el = document.createElement('div');
        el.className = `rounded-xl px-4 py-3 text-sm text-white shadow-lg ${ok ? 'bg-emerald-700' : 'bg-rose-700'}`;
        el.textContent = msg;
        document.getElementById('notification-container')?.appendChild(el);
        setTimeout(() => el.remove(), 4500);
    };

    document.getElementById('sync-steam-free-btn')?.addEventListener('click', async () => {
        const status = document.getElementById('sync-steam-status');
        const catalog = document.getElementById('sync-steam-catalog')?.checked;
        status.textContent = 'Sincronizando…';
        try {
            const res = await fetch(@json(route('admin.sync-steam-free')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ catalog: !!catalog }),
            });
            const data = await res.json();
            status.textContent = data.message || (data.success ? 'OK' : 'Falhou');
            toast(data.message || 'Sync concluído', !!data.success);
        } catch (e) {
            status.textContent = 'Erro';
            toast('Falha no sync Steam', false);
        }
    });

    document.getElementById('normalize-stores-btn')?.addEventListener('click', async () => {
        try {
            const res = await fetch(@json(route('admin.normalize-stores')), {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            });
            const data = await res.json();
            toast(data.message || 'Normalização concluída', !!data.success);
            if (data.success) setTimeout(() => location.reload(), 900);
        } catch (e) {
            toast('Falha ao normalizar lojas', false);
        }
    });

    ['fetchDealsForm', 'collectDealsForm', 'cleanupForm'].forEach((id) => {
        const form = document.getElementById(id);
        if (!form) return;
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd,
                });
                const data = await res.json().catch(() => ({ success: res.ok, message: res.ok ? 'Concluído' : 'Falhou' }));
                toast(data.message || (data.success ? 'Concluído' : 'Falhou'), !!data.success);
            } catch (err) {
                toast('Erro na requisição', false);
            }
        });
    });
})();
</script>
@endsection
