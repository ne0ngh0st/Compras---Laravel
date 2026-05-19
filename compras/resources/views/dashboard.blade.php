<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-semibold text-compras-heading-fg">Dashboard</h1>
                <p class="text-sm text-compras-primary-muted mt-0.5">
                    Bem-vindo, {{ Auth::user()->name }}
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border border-compras-primary-muted/30
                         bg-compras-primary/10 px-3 py-1 text-xs font-medium text-compras-primary-muted">
                {{ Auth::user()->role_label }}
            </span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-compras.flash-messages />

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-compras.stat-card
                label="Total Produtos"
                value="—"
                detail="Fase 2"
            />
            <x-compras.stat-card
                label="Em Ruptura"
                value="—"
                variant="danger"
                detail="Fase 2"
            />
            <x-compras.stat-card
                label="Pedidos em Aberto"
                value="—"
                variant="warning"
                detail="Fase 3"
            />
            <x-compras.stat-card
                label="Valor em Estoque"
                value="—"
                variant="success"
                detail="Fase 2"
            />
        </div>

        {{-- Alertas de ruptura --}}
        <x-compras.panel title="Alertas de Ruptura">
            <x-compras.empty-state message="Os alertas de ruptura estarão disponíveis na Fase 2, após o carregamento dos produtos." />
        </x-compras.panel>

        {{-- Pedidos recentes --}}
        <x-compras.panel title="Pedidos Recentes">
            <x-compras.empty-state message="Os pedidos recentes estarão disponíveis na Fase 3." />
        </x-compras.panel>
    </div>
</x-app-layout>
