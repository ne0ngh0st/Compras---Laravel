<x-app-layout>
    <x-slot name="title">Editar Utilizador</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('admin.users.index') }}"
                   class="text-sm font-medium text-compras-primary-muted hover:text-compras-on-primary">
                    ← Utilizadores
                </a>
                <h1 class="mt-1 text-xl font-semibold text-compras-heading-fg">Editar — {{ $user->name }}</h1>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-2xl">
        <x-compras.flash-messages />

        <div class="rounded-lg border border-compras-border-strong bg-compras-surface p-6 shadow-sm">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-input-label for="name" value="Nome completo" />
                        <x-text-input id="name" name="name" type="text"
                                      :value="old('name', $user->name)" required class="mt-1" />
                        <x-input-error :messages="$errors->get('name')" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email"
                                      :value="old('email', $user->email)" required class="mt-1" />
                        <x-input-error :messages="$errors->get('email')" />
                    </div>

                    <div>
                        <x-input-label for="cod_comprador" value="Código do Comprador (opcional)" />
                        <x-text-input id="cod_comprador" name="cod_comprador" type="text"
                                      :value="old('cod_comprador', $user->cod_comprador)"
                                      class="mt-1" placeholder="Ex: CRISTIANE" />
                        <x-input-error :messages="$errors->get('cod_comprador')" />
                    </div>

                    <div>
                        <x-input-label for="role" value="Papel" />
                        <select id="role" name="role" required
                                class="mt-1 w-full rounded-md border-compras-border bg-compras-surface
                                       text-compras-text shadow-sm text-sm
                                       focus:border-compras-ring focus:ring-compras-ring">
                            @foreach($roles as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('role', $user->roles->first()?->name) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Nova palavra-passe (deixar vazio para manter)" />
                        <x-text-input id="password" name="password" type="password" class="mt-1" />
                        <x-input-error :messages="$errors->get('password')" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirmar nova palavra-passe" />
                        <x-text-input id="password_confirmation" name="password_confirmation"
                                      type="password" class="mt-1" />
                    </div>
                </div>

                <div class="flex flex-wrap justify-end gap-2 border-t border-compras-border pt-5">
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex rounded-md border border-compras-border bg-compras-surface
                              px-4 py-2 text-sm font-medium text-compras-text
                              hover:bg-compras-surface-raised transition">
                        Cancelar
                    </a>
                    <x-primary-button>Guardar Alterações</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
