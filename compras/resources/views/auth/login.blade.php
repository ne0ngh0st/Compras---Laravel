<x-guest-layout>
    <div class="rounded-xl border border-compras-border bg-compras-surface p-8 shadow-sm">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-compras-text">Entrar na sua conta</h2>
            <p class="mt-1 text-sm text-compras-muted">Introduza as suas credenciais para continuar.</p>
        </div>

        {{-- Session Status --}}
        @if (session('status'))
            <div class="mb-4 rounded-md border border-compras-success-border bg-compras-success-bg px-4 py-3 text-sm text-compras-success-fg">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" type="email" name="email"
                              :value="old('email')" required autofocus autocomplete="username"
                              class="mt-1" placeholder="utilizador@autopel.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <x-input-label for="password" value="Palavra-passe" />
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-xs text-compras-primary hover:text-compras-primary-hover">
                            Esqueceu-se?
                        </a>
                    @endif
                </div>
                <x-text-input id="password" type="password" name="password"
                              required autocomplete="current-password"
                              class="mt-1" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-compras-border text-compras-primary shadow-sm
                              focus:ring-compras-ring">
                <label for="remember_me" class="ms-2 text-sm text-compras-muted">
                    Manter sessão iniciada
                </label>
            </div>

            <x-primary-button class="w-full justify-center py-2.5">
                Entrar
            </x-primary-button>
        </form>
    </div>
</x-guest-layout>
