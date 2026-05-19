<x-app-layout>
    <x-slot name="title">Utilizadores</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-compras-heading-fg">Utilizadores</h1>
            <a href="{{ route('admin.users.create') }}">
                <x-primary-button>Novo Utilizador</x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="space-y-4">
        <x-compras.flash-messages />

        <x-compras.panel title="Lista de Utilizadores" :padding="false">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-compras-surface-raised">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-compras-muted">Nome</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-compras-muted">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-compras-muted">Código</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-compras-muted">Papel</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-compras-muted">Criado em</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-compras-border">
                        @forelse($users as $user)
                            <tr class="hover:bg-compras-surface-raised transition-colors">
                                <td class="px-4 py-3 font-medium text-compras-text">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-compras-muted">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-compras-muted">{{ $user->cod_comprador ?: '—' }}</td>
                                <td class="px-4 py-3">
                                    @php $role = $user->roles->first(); @endphp
                                    @if($role)
                                        <span @class([
                                            'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium',
                                            'bg-compras-danger-bg text-compras-danger-fg border-compras-danger-border' => $role->name === 'admin',
                                            'bg-compras-info-bg text-compras-info-fg border-compras-info-border' => $role->name === 'gestor',
                                            'bg-compras-success-bg text-compras-success-fg border-compras-success-border' => $role->name === 'comprador',
                                            'bg-compras-bg-subtle text-compras-muted border-compras-border' => $role->name === 'visualizador',
                                        ])>
                                            {{ $user->role_label }}
                                        </span>
                                    @else
                                        <span class="text-compras-muted text-xs">Sem papel</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-compras-muted text-xs">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="text-xs text-compras-primary hover:text-compras-primary-hover font-medium">
                                            Editar
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Eliminar o utilizador {{ $user->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-xs text-compras-danger-fg hover:opacity-75 font-medium">
                                                    Eliminar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8">
                                    <x-compras.empty-state message="Nenhum utilizador encontrado." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="border-t border-compras-border px-4 py-3">
                    {{ $users->links() }}
                </div>
            @endif
        </x-compras.panel>
    </div>
</x-app-layout>
