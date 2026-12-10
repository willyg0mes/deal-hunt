<section>
    <header>
        <h2 class="text-base font-bold sm:text-lg" style="color: var(--dh-text)">Atualizar senha</h2>
        <p class="mt-1 text-sm" style="color: var(--dh-text-muted)">Use uma senha longa e única para proteger a conta.</p>
    </header>

    <form method="post" action="{{ route('profile.password.update') }}" class="mt-4 space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Senha atual</label>
            <input id="update_password_current_password" name="current_password" type="password" class="dh-input" autocomplete="current-password" />
            @error('current_password', 'updatePassword')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Nova senha</label>
            <input id="update_password_password" name="password" type="password" class="dh-input" autocomplete="new-password" />
            @error('password', 'updatePassword')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-1 block text-sm font-medium" style="color: var(--dh-text)">Confirmar senha</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="dh-input" autocomplete="new-password" />
            @error('password_confirmation', 'updatePassword')
                <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="dh-btn-primary !py-2">Salvar</button>
            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-emerald-400"
                >Salvo.</p>
            @endif
        </div>
    </form>
</section>
