@extends('layouts.app')

@section('title', 'Perfil | '.config('app.name', 'DealHunt'))
@section('meta_robots', 'noindex,nofollow')

@section('content')
@php
    $user = Auth::user();
@endphp
<div class="mx-auto max-w-3xl space-y-5 px-4 py-6 sm:px-6 sm:py-8">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl" style="color: var(--dh-text)">Perfil</h1>
        <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Conta, segurança e preferências</p>
    </div>

    <div class="dh-panel flex flex-col items-center gap-4 p-4 sm:flex-row sm:items-center sm:gap-6 sm:p-6">
        <img
            src="{{ $user->profile_photo_url ?? asset('images/default-avatar.png') }}"
            alt="Foto de perfil"
            class="h-20 w-20 rounded-full object-cover ring-2 ring-rose-500/40 shadow-lg sm:h-24 sm:w-24"
        />
        <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="flex w-full flex-col gap-2 sm:w-auto">
            @csrf
            <label class="text-xs font-medium text-stone-400" for="profile_photo">Nova foto</label>
            <input
                id="profile_photo"
                type="file"
                name="profile_photo"
                accept="image/*"
                class="block w-full text-sm text-stone-200 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-rose-700 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-rose-600"
            />
            <button type="submit" class="dh-btn-primary !py-2">Atualizar foto</button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <div class="dh-panel p-4 sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="dh-panel p-4 sm:p-6">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="dh-panel p-4 sm:p-6">
        <h2 class="mb-3 text-base font-bold text-white sm:text-lg">Segurança</h2>
        <ul class="space-y-2 text-sm text-stone-300">
            <li class="flex flex-wrap items-center gap-2">
                <span class="text-stone-500">E-mail verificado</span>
                <span class="font-semibold {{ $user->hasVerifiedEmail() ? 'text-emerald-400' : 'text-amber-300' }}">
                    {{ $user->hasVerifiedEmail() ? 'Sim' : 'Não' }}
                </span>
            </li>
            <li class="flex flex-wrap items-center gap-2">
                <span class="text-stone-500">Último login</span>
                <span class="font-semibold text-white">
                    {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'N/A' }}
                </span>
            </li>
            <li class="flex flex-wrap items-center gap-2">
                <span class="text-stone-500">2FA</span>
                @if($user->two_factor_secret)
                    <span class="font-semibold text-emerald-400">Ativado</span>
                    <form method="POST" action="{{ route('two-factor.disable') }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-rose-300 underline hover:text-rose-200">Desativar</button>
                    </form>
                @else
                    <span class="font-semibold text-rose-300">Desativado</span>
                    <form method="POST" action="{{ route('two-factor.enable') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-emerald-400 underline hover:text-emerald-300">Ativar</button>
                    </form>
                @endif
            </li>
        </ul>

        @if($user->two_factor_secret)
            <div class="mt-5 border-t border-stone-800 pt-5">
                <h3 class="mb-3 text-sm font-bold text-white">QR Code do autenticador</h3>
                <div class="flex justify-center rounded-xl bg-stone-950/70 p-4">
                    <div class="w-full max-w-xs [&>svg]:mx-auto [&>svg]:h-auto [&>svg]:w-full">
                        {!! $user->twoFactorQrCodeSvg() !!}
                    </div>
                </div>
                <h4 class="mb-2 mt-4 text-sm font-bold text-white">Códigos de recuperação</h4>
                <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach($user->recoveryCodes() as $code)
                        <li class="rounded-lg bg-stone-950/80 px-3 py-2 text-center font-mono text-xs text-stone-200 break-all">{{ $code }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-3 text-base font-bold text-white sm:text-lg">Histórico de logins</h2>
            <div class="custom-scroll max-h-80 space-y-3 overflow-y-auto pr-1">
                @forelse($user->loginHistories()->latest('logged_in_at')->limit(10)->get() as $login)
                    @php
                        $browser = Str::contains($login->device, 'Chrome') ? 'Chrome'
                            : (Str::contains($login->device, 'Firefox') ? 'Firefox'
                            : (Str::contains($login->device, 'Safari') ? 'Safari'
                            : (Str::contains($login->device, 'Edge') ? 'Edge' : 'Outro')));
                    @endphp
                    <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3 text-sm">
                        <p class="font-medium text-stone-200">{{ \Carbon\Carbon::parse($login->logged_in_at)->format('d/m/Y H:i') }}</p>
                        <p class="mt-1 text-xs text-stone-500">IP <span class="font-mono text-stone-300">{{ $login->ip }}</span> · {{ $browser }}</p>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">Nenhum login registrado.</p>
                @endforelse
            </div>
        </div>

        <div class="dh-panel p-4 sm:p-6">
            <h2 class="mb-3 text-base font-bold text-white sm:text-lg">Dispositivos confiáveis</h2>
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
                    <div class="rounded-xl border border-stone-800 bg-stone-950/50 px-3 py-3">
                        <p class="font-semibold text-white">{{ $os }} · {{ $deviceType }}</p>
                        <p class="mt-0.5 text-xs text-stone-400">{{ $browser }}</p>
                        <p class="mt-1 font-mono text-xs text-stone-500">IP {{ $device->ip }}</p>
                        <p class="mt-1 text-xs text-stone-500">Expira {{ \Carbon\Carbon::parse($device->expires_at)->format('d/m/Y H:i') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">Nenhum dispositivo confiável.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="dh-panel border-rose-500/25 p-4 sm:p-6">
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>

<style>
.custom-scroll::-webkit-scrollbar { width: 6px; }
.custom-scroll::-webkit-scrollbar-track { background: rgba(0,0,0,.25); border-radius: 3px; }
.custom-scroll::-webkit-scrollbar-thumb { background-color: rgba(225,29,72,.45); border-radius: 3px; }
</style>
@endsection
