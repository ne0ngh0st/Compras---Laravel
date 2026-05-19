<nav x-data="{ open: false }" class="border-b border-compras-border bg-compras-surface shadow-sm">
    <div class="w-full px-3 sm:px-4 lg:px-6">
        <div class="flex h-16 justify-between">

            {{-- Logo + links desktop --}}
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center">
                    <span class="text-lg font-semibold tracking-tight text-compras-primary">
                        Compras <span class="text-compras-text-muted font-normal text-sm">Autopel</span>
                    </span>
                </a>

                <div class="hidden sm:flex sm:items-center sm:gap-1 sm:ms-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @can('produtos.view')
                        <x-nav-link :href="route('produtos.index')" :active="request()->routeIs('produtos.*')">
                            Produtos
                        </x-nav-link>
                    @endcan

                    @can('pedidos.view')
                        <x-nav-link :href="route('pedidos.index')" :active="request()->routeIs('pedidos.*')">
                            Pedidos
                        </x-nav-link>
                    @endcan

                    @can('fornecedores.view')
                        <x-nav-link :href="route('fornecedores.index')" :active="request()->routeIs('fornecedores.*')">
                            Fornecedores
                        </x-nav-link>
                    @endcan

                    @can('relatorios.view')
                        <x-nav-link :href="route('relatorios.index')" :active="request()->routeIs('relatorios.*')">
                            Relatórios
                        </x-nav-link>
                    @endcan

                    @can('users.manage')
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.*')">
                            Utilizadores
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            {{-- Perfil (desktop) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-md border border-compras-border
                                       bg-compras-surface px-3 py-2 text-sm font-medium text-compras-text
                                       transition hover:bg-compras-surface-raised focus:outline-none
                                       focus:ring-2 focus:ring-compras-ring focus:ring-offset-1">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-compras-muted" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-compras-border">
                            <p class="text-xs text-compras-muted">Sessão iniciada como</p>
                            <p class="text-sm font-medium text-compras-text truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Terminar sessão
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger (mobile) --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center rounded-md p-2 text-compras-muted
                               transition hover:bg-compras-surface-raised hover:text-compras-text
                               focus:outline-none focus:ring-2 focus:ring-inset focus:ring-compras-ring">
                    <svg class="h-6 w-6" :class="{'hidden': open, 'block': ! open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6" :class="{'block': open, 'hidden': ! open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu mobile --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-compras-border">
        <div class="space-y-1 pb-3 pt-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>

            @can('produtos.view')
                <x-responsive-nav-link :href="route('produtos.index')" :active="request()->routeIs('produtos.*')">Produtos</x-responsive-nav-link>
            @endcan
            @can('pedidos.view')
                <x-responsive-nav-link :href="route('pedidos.index')" :active="request()->routeIs('pedidos.*')">Pedidos</x-responsive-nav-link>
            @endcan
            @can('fornecedores.view')
                <x-responsive-nav-link :href="route('fornecedores.index')" :active="request()->routeIs('fornecedores.*')">Fornecedores</x-responsive-nav-link>
            @endcan
            @can('relatorios.view')
                <x-responsive-nav-link :href="route('relatorios.index')" :active="request()->routeIs('relatorios.*')">Relatórios</x-responsive-nav-link>
            @endcan
            @can('users.manage')
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.*')">Utilizadores</x-responsive-nav-link>
            @endcan
        </div>

        <div class="border-t border-compras-border pb-1 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-compras-text">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-compras-muted">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Perfil</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Terminar sessão
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
