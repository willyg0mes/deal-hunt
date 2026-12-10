<section>
    <header>
        <h2 class="text-base font-bold sm:text-lg" style="color: var(--dh-text)">Informações do perfil</h2>
        <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Atualize nome, e-mail e preferências.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Nome</label>
            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" class="dh-input" />
            @error('name')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" class="dh-input" />
            @error('email')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="currency" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Moeda</label>
                <select name="currency" id="currency" class="dh-input">
                    @php
                        $currencyService = app(\App\Services\CurrencyConversionService::class);
                        $currencies = $currencyService->getSupportedCurrencies();
                        $userCurrency = old('currency', auth()->user()->currency ?? 'BRL');
                    @endphp
                    @foreach($currencies as $code => $info)
                        <option value="{{ $code }}" {{ $userCurrency === $code ? 'selected' : '' }}>
                            {{ $info['symbol'] }} {{ $info['name'] }} ({{ $code }})
                        </option>
                    @endforeach
                </select>
                @error('currency')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="locale" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Idioma</label>
                <select name="locale" id="locale" class="dh-input">
                    @php
                        $userLocale = old('locale', auth()->user()->locale ?? 'pt-BR');
                    @endphp
                    <option value="pt-BR" {{ $userLocale === 'pt-BR' ? 'selected' : '' }}>Português (Brasil)</option>
                    <option value="en-US" {{ $userLocale === 'en-US' ? 'selected' : '' }}>English (US)</option>
                    <option value="es-ES" {{ $userLocale === 'es-ES' ? 'selected' : '' }}>Español</option>
                </select>
                @error('locale')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="dh-btn-primary !py-2">Salvar</button>
        </div>

        @if (session('status') === 'profile-updated')
            <p class="mt-2 text-sm text-emerald-400">Perfil atualizado com sucesso.</p>
        @endif
    </form>
</section>
