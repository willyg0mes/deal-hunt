<section class="space-y-4">
    <header>
        <h2 class="text-base font-bold text-rose-300 sm:text-lg">Excluir conta</h2>
        <p class="mt-1 text-sm text-stone-400">
            Ao excluir, seus dados e wishlist são removidos permanentemente. Baixe o que precisar antes.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="dh-btn !border !border-rose-500/50 !bg-rose-950/70 text-rose-100 hover:!bg-rose-900/80"
    >Excluir conta</button>

    <div
        x-data="{ show: false }"
        x-on:open-modal.window="$event.detail == 'confirm-user-deletion' ? show = true : null"
        x-on:close.stop="show = false"
        x-on:keydown.escape.window="show = false"
        x-show="show"
        class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
        style="display: none;"
    >
        <div x-show="show" class="fixed inset-0 transform transition-all" x-on:click="show = false"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="absolute inset-0 bg-black/70"></div>
        </div>

        <div x-show="show"
             class="dh-panel relative mx-auto mb-6 overflow-hidden sm:w-full sm:max-w-md"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-5 sm:p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-bold text-white">Confirmar exclusão</h2>
                <p class="mt-2 text-sm text-stone-400">
                    Digite sua senha para confirmar a exclusão permanente da conta.
                </p>

                <div class="mt-5">
                    <label for="password" class="sr-only">Senha</label>
                    <input id="password" name="password" type="password" class="dh-input" placeholder="Senha" />
                    @error('password', 'userDeletion')
                        <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" x-on:click="show = false" class="dh-btn-ghost">Cancelar</button>
                    <button type="submit" class="dh-btn !border !border-rose-500/50 !bg-rose-700 text-white hover:!bg-rose-600">
                        Excluir conta
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
