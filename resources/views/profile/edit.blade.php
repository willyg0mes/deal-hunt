@extends('layouts.app')

@section('title', 'Editar conta | '.config('app.name', 'DealHunt'))
@section('meta_robots', 'noindex,nofollow')

@section('content')
@php
    $user = Auth::user();
@endphp

<div
    class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8"
    x-data="{ tab: @js(request('tab', 'perfil')) }"
>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl" style="color: var(--dh-text)">Editar conta</h1>
            <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Dados, segurança, sessões e preferências</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-rose-600 hover:text-rose-500 dark:text-rose-300">Voltar à conta</a>
    </div>

    <div class="dh-panel mb-6 flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
        <img
            src="{{ $user->profile_photo_url ?? asset('images/default-avatar.png') }}"
            alt="Foto de perfil"
            class="h-20 w-20 rounded-full object-cover ring-2 ring-rose-500/35 shadow-lg sm:h-24 sm:w-24"
        />
        <div class="min-w-0 flex-1">
            <p class="truncate text-lg font-bold" style="color: var(--dh-text)">{{ $user->name }}</p>
            <p class="truncate text-sm" style="color: var(--dh-text-muted)">{{ $user->email }}</p>
            <p class="mt-1 text-xs" style="color: var(--dh-text-muted)">
                Membro desde {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                · {{ $user->hasVerifiedEmail() ? 'E-mail verificado' : 'E-mail pendente' }}
            </p>
        </div>
        <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="flex w-full flex-col gap-2 sm:w-auto">
            @csrf
            <label class="text-xs font-medium" style="color: var(--dh-text-muted)" for="profile_photo">Nova foto</label>
            <input
                id="profile_photo"
                type="file"
                name="profile_photo"
                accept="image/*"
                class="block w-full text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-rose-700 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-rose-600"
            />
            <button type="submit" class="dh-btn-primary !py-2">Atualizar foto</button>
        </form>
    </div>

    <div class="mb-5 flex gap-2 overflow-x-auto pb-1" role="tablist" aria-label="Seções da conta">
        @foreach([
            'perfil' => 'Perfil',
            'seguranca' => 'Segurança',
            'sessoes' => 'Sessões',
            'risco' => 'Zona de risco',
        ] as $key => $label)
            <button
                type="button"
                role="tab"
                @click="tab = '{{ $key }}'"
                :aria-selected="(tab === '{{ $key }}').toString()"
                class="shrink-0 rounded-xl px-4 py-2.5 text-sm font-semibold transition"
                :class="tab === '{{ $key }}' ? 'bg-rose-600 text-white shadow' : 'border'"
                :style="tab === '{{ $key }}' ? '' : 'border-color: var(--dh-border); color: var(--dh-text)'"
            >{{ $label }}</button>
        @endforeach
    </div>

    <div x-show="tab === 'perfil'" x-cloak class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <div class="dh-panel p-4 sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="dh-panel space-y-4 p-4 sm:p-6">
            <h2 class="text-base font-bold sm:text-lg" style="color: var(--dh-text)">Atalhos</h2>
            <a href="{{ route('wishlist.index') }}" class="dh-btn-ghost w-full justify-between">Wishlist <span aria-hidden="true">→</span></a>
            <a href="{{ route('notifications.index') }}" class="dh-btn-ghost w-full justify-between">Notificações <span aria-hidden="true">→</span></a>
            <a href="{{ route('dashboard') }}" class="dh-btn-ghost w-full justify-between">Minha conta <span aria-hidden="true">→</span></a>
            <p class="text-xs" style="color: var(--dh-text-muted)">
                Preferências de moeda e idioma afetam preços e textos do catálogo.
            </p>
        </div>
    </div>

    <div x-show="tab === 'seguranca'" x-cloak class="space-y-5">
        <div class="dh-panel p-4 sm:p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-3 text-base font-bold sm:text-lg" style="color: var(--dh-text)">Autenticação em duas etapas</h2>
            <ul class="space-y-3 text-sm" style="color: var(--dh-text)">
                <li class="flex flex-wrap items-center gap-2">
                    <span style="color: var(--dh-text-muted)">Status</span>
                    @if($user->two_factor_secret)
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400">Ativado</span>
                        <form method="POST" action="{{ route('two-factor.disable') }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-rose-600 underline dark:text-rose-300">Desativar</button>
                        </form>
                    @else
                        <span class="font-semibold text-amber-600 dark:text-amber-300">Desativado</span>
                        <form method="POST" action="{{ route('two-factor.enable') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-emerald-600 underline dark:text-emerald-400">Ativar</button>
                        </form>
                    @endif
                </li>
                <li class="flex flex-wrap items-center gap-2">
                    <span style="color: var(--dh-text-muted)">E-mail verificado</span>
                    <span class="font-semibold {{ $user->hasVerifiedEmail() ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-300' }}">
                        {{ $user->hasVerifiedEmail() ? 'Sim' : 'Não' }}
                    </span>
                </li>
                <li class="flex flex-wrap items-center gap-2">
                    <span style="color: var(--dh-text-muted)">Último login</span>
                    <span class="font-semibold">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'N/A' }}</span>
                </li>
            </ul>

            @if($user->two_factor_secret)
                <div class="mt-5 border-t pt-5" style="border-color: var(--dh-border)">
                    <h3 class="mb-3 text-sm font-bold" style="color: var(--dh-text)">QR Code do autenticador</h3>
                    <div class="flex justify-center rounded-xl p-4" style="background: color-mix(in srgb, var(--dh-bg) 80%, transparent)">
                        <div class="w-full max-w-xs [&>svg]:mx-auto [&>svg]:h-auto [&>svg]:w-full">
                            {!! $user->twoFactorQrCodeSvg() !!}
                        </div>
                    </div>
                    <h4 class="mb-2 mt-4 text-sm font-bold" style="color: var(--dh-text)">Códigos de recuperação</h4>
                    <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach($user->recoveryCodes() as $code)
                            <li class="rounded-lg px-3 py-2 text-center font-mono text-xs break-all" style="background: color-mix(in srgb, var(--dh-bg) 80%, transparent); color: var(--dh-text)">{{ $code }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <div x-show="tab === 'sessoes'" x-cloak class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-3 text-base font-bold sm:text-lg" style="color: var(--dh-text)">Histórico de logins</h2>
            <div class="custom-scroll max-h-80 space-y-3 overflow-y-auto pr-1">
                @forelse($user->loginHistories()->latest('logged_in_at')->limit(10)->get() as $login)
                    @php
                        $browser = Str::contains($login->device, 'Chrome') ? 'Chrome'
                            : (Str::contains($login->device, 'Firefox') ? 'Firefox'
                            : (Str::contains($login->device, 'Safari') ? 'Safari'
                            : (Str::contains($login->device, 'Edge') ? 'Edge' : 'Outro')));
                    @endphp
                    <div class="rounded-xl border px-3 py-3 text-sm" style="border-color: var(--dh-border); background: color-mix(in srgb, var(--dh-bg) 55%, transparent)">
                        <p class="font-medium" style="color: var(--dh-text)">{{ \Carbon\Carbon::parse($login->logged_in_at)->format('d/m/Y H:i') }}</p>
                        <p class="mt-1 text-xs" style="color: var(--dh-text-muted)">IP <span class="font-mono">{{ $login->ip }}</span> · {{ $browser }}</p>
                    </div>
                @empty
                    <p class="text-sm" style="color: var(--dh-text-muted)">Nenhum login registrado.</p>
                @endforelse
            </div>
        </div>

        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-3 text-base font-bold sm:text-lg" style="color: var(--dh-text)">Dispositivos confiáveis</h2>
            <div class="custom-scroll max-h-80 space-y-3 overflow-y-auto pr-1">
                @forelse($user->trustedDevices as $device)
                    @php
                        $ua = $device->user_agent;
                        $browser = Str::contains($ua, 'Edge') ? 'Edge'
                            : (Str::contains($ua, 'Chrome') ? 'Chrome'
                            : (Str::contains($ua, 'Firefox') ? 'Firefox'
                            : (Str::contains($ua, 'Safari') ? 'Safari' : 'Outro')));
                        $os = Str::contains($ua, 'Windows') ? 'Windows'
                            : (Str::contains($ua, 'Macintosh') ? 'Mac'
                            : (Str::contains($ua, 'Linux') ? 'Linux'
                            : (Str::contains($ua, 'Android') ? 'Android'
                            : (Str::contains($ua, 'iPhone') || Str::contains($ua, 'iPad') ? 'iOS' : 'Outro'))));
                        $deviceType = (Str::contains($ua, 'Mobile') || Str::contains($ua, 'Android') || Str::contains($ua, 'iPhone') || Str::contains($ua, 'iPad')) ? 'Mobile' : 'Desktop';
                    @endphp
                    <div class="rounded-xl border px-3 py-3" style="border-color: var(--dh-border); background: color-mix(in srgb, var(--dh-bg) 55%, transparent)">
                        <p class="font-semibold" style="color: var(--dh-text)">{{ $os }} · {{ $deviceType }}</p>
                        <p class="mt-0.5 text-xs" style="color: var(--dh-text-muted)">{{ $browser }}</p>
                        <p class="mt-1 font-mono text-xs" style="color: var(--dh-text-muted)">IP {{ $device->ip }}</p>
                        <p class="mt-1 text-xs" style="color: var(--dh-text-muted)">Expira {{ \Carbon\Carbon::parse($device->expires_at)->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-sm" style="color: var(--dh-text-muted)">Nenhum dispositivo confiável.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div x-show="tab === 'risco'" x-cloak>
        <div class="dh-panel border-rose-500/30 p-4 sm:p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>

<style>
.custom-scroll::-webkit-scrollbar { width: 6px; }
.custom-scroll::-webkit-scrollbar-track { background: rgba(0,0,0,.15); border-radius: 3px; }
.custom-scroll::-webkit-scrollbar-thumb { background-color: rgba(201,24,69,.45); border-radius: 3px; }
</style>
@endsection
