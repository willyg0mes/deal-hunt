@extends('layouts.app')

@section('title', 'Notificações | '.config('app.name', 'DealHunt'))
@section('meta_robots', 'noindex,nofollow')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl" style="color: var(--dh-text)">Notificações</h1>
            <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">
                <span class="font-semibold text-rose-600 dark:text-rose-300">{{ $unreadCount }}</span> não lida(s)
                · {{ $totalCount }} no total
            </p>
        </div>

        @if($totalCount > 0)
            <div class="flex flex-wrap gap-2">
                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.markAll') }}">
                        @csrf
                        <button type="submit" class="dh-btn-ghost !py-2 !text-xs sm:!text-sm">
                            Marcar todas como lidas
                        </button>
                    </form>
                @endif

                <form method="POST" action="{{ route('notifications.destroyRead') }}" onsubmit="return confirm('Remover todas as notificações já lidas?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dh-btn-ghost !py-2 !text-xs sm:!text-sm">
                        Limpar lidas
                    </button>
                </form>

                <form method="POST" action="{{ route('notifications.destroyAll') }}" onsubmit="return confirm('Apagar TODAS as notificações? Esta ação não pode ser desfeita.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dh-btn !border !border-rose-500/40 !bg-rose-950/60 !py-2 !text-xs text-rose-200 sm:!text-sm hover:!bg-rose-900/70">
                        Limpar todas
                    </button>
                </form>
            </div>
        @endif
    </div>

    @if(session('status'))
        <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-950/40 px-4 py-3 text-sm text-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    @if ($notifications->isEmpty())
        <div class="dh-panel px-6 py-14 text-center">
            <p class="font-semibold text-stone-200">Nenhuma notificação ainda</p>
            <p class="mt-2 text-sm text-stone-400">Adicione jogos à wishlist para receber alertas de preço.</p>
            <a href="{{ route('wishlist.index') }}" class="dh-btn-primary mt-6 inline-flex">Ir para wishlist</a>
        </div>
    @else
        <ul class="space-y-3">
            @foreach ($notifications as $notification)
                <li class="dh-panel p-4 sm:p-5 {{ $notification->read ? 'opacity-75' : 'ring-1 ring-rose-500/25' }}">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm sm:text-base {{ $notification->read ? 'text-stone-400' : 'font-semibold text-white' }}">
                                {{ $notification->message }}
                            </p>
                            <p class="mt-1 text-xs text-stone-500">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                            @if ($notification->game)
                                <a href="{{ route('games.show', $notification->game) }}" class="mt-2 inline-flex text-sm font-semibold text-rose-300 hover:text-rose-200">
                                    Ver jogo
                                </a>
                            @endif
                        </div>

                        <div class="flex shrink-0 flex-row gap-2 sm:flex-col sm:items-stretch">
                            @if (!$notification->read)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="flex-1 sm:flex-none">
                                    @csrf
                                    <button class="dh-btn-ghost w-full !py-2 !text-xs sm:!text-sm">Marcar lida</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}" class="flex-1 sm:flex-none">
                                @csrf
                                @method('DELETE')
                                <button class="dh-btn w-full !border !border-rose-500/30 !bg-rose-950/40 !py-2 !text-xs text-rose-200 sm:!text-sm hover:!bg-rose-900/50">
                                    Excluir
                                </button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        @if($notifications->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $notifications->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
