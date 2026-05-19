<x-app-layout>
    <x-slot name="title">{{ $modulo }}</x-slot>

    <x-slot name="header">
        <h1 class="text-xl font-semibold text-compras-heading-fg">{{ $modulo }}</h1>
    </x-slot>

    <x-compras.panel>
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="mb-4 rounded-full bg-compras-primary-muted/30 p-4">
                <svg class="h-10 w-10 text-compras-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <h2 class="text-base font-semibold text-compras-text">{{ $modulo }} — Em construção</h2>
            <p class="mt-2 text-sm text-compras-muted max-w-sm">
                Este módulo será implementado nas próximas fases do projecto.
            </p>
        </div>
    </x-compras.panel>
</x-app-layout>
