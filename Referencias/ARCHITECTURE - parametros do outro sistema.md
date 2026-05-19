# Documentação de Arquitectura — Sistema de Licitações

> **Propósito:** referência completa para um agente de IA construir um novo sistema com o mesmo
> look & feel, mesma stack e mesma estrutura de autenticação/permissões.
> Produzido em 19/05/2026.

---

## 1. Stack e Versões

### Backend

| Tecnologia | Versão / Pacote |
|---|---|
| PHP | `^8.2` |
| Laravel Framework | `^12.0` |
| Laravel Breeze | `^2.4` (auth scaffolding) |
| Spatie Laravel Permission | `^6.10` (roles + permissões) |
| barryvdh/laravel-dompdf | `^3.1` (geração de PDF) |
| phpoffice/phpspreadsheet | `^5.7` (import Excel/CSV) |
| Laravel Reverb | `^1.10` (WebSockets) |
| Laravel Tinker | `^2.10.1` |

### Frontend

| Tecnologia | Versão |
|---|---|
| Vite | `^7.0.7` |
| Tailwind CSS | `^3.1.0` |
| `@tailwindcss/forms` | `^0.5.2` |
| Alpine.js | `^3.4.2` |
| Axios | `^1.11.0` |
| FullCalendar | `^6.1.20` (core + daygrid + interaction + list) |
| laravel-echo | `^2.3.3` |
| pusher-js | `^5.0` |
| pdfjs-dist | `^4.10.38` |

**Template engine:** Laravel Blade (sem Inertia nem Livewire).

---

## 2. Estrutura de Pastas Relevante

```
licitacoes/
├── app/
│   ├── Actions/              # Acções de domínio (Contratos, Pregão)
│   ├── Casts/                # Eloquent casts customizados
│   ├── Database/Connectors/  # NeonPostgresConnector (Neon serverless)
│   ├── Enums/                # PregaoImportRunStatus
│   ├── Events/               # PregaoMessageCreated (Reverb)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/        # UserController (CRUD utilizadores)
│   │   │   ├── Auth/         # Breeze controllers
│   │   │   ├── ContratosController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── NotificationController.php
│   │   │   ├── PregaoController.php
│   │   │   ├── PregaoImportController.php
│   │   │   ├── PregaoMessageController.php
│   │   │   └── ProfileController.php
│   │   └── Requests/         # Form Requests por domínio
│   ├── Jobs/                 # ImportPregoesJob (queue)
│   ├── Models/               # User, Pregao, Gerenciador, Licitacao, …
│   ├── Notifications/        # PregaoChatMessageNotification
│   ├── Policies/             # LicitacaoPolicy, PregaoPolicy, UserPolicy, …
│   ├── Providers/            # AppServiceProvider
│   ├── Queries/              # PregaoListQuery, PregaoCalendarQuery, PregaoFiltrosQuery
│   ├── Services/
│   │   ├── Contratos/        # Visibilidade, detalhes, importação, arquivos
│   │   └── Dashboard/        # DashboardOverviewService
│   ├── Support/
│   │   ├── Auth/LicitacaoRole.php        # Constantes dos papéis
│   │   ├── Contratos/                    # Grupos AVN, SQL listagem
│   │   └── Permissions/                  # Constantes de permissões
│   └── View/Components/      # AppLayout, GuestLayout, LoginLayout
│
├── config/
│   ├── auth.php
│   ├── licitacoes.php        # Config específica da app (ex: seed password)
│   ├── permission.php        # Config Spatie
│   └── pregoes_import.php    # Configuração do import
│
├── database/
│   ├── migrations/           # 16 migrations
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── RoleAndPermissionSeeder.php   # Fonte da verdade da matriz de permissões
│
├── resources/
│   ├── css/
│   │   ├── app.css                        # Entry point CSS
│   │   ├── design-tokens.css              # Variáveis --licit-* (ÚNICA FONTE DE CORES)
│   │   ├── tailwind.theme.extend.colors.cjs  # Mapeia tokens → classes Tailwind
│   │   └── pregoes-calendar.css           # Estilos FullCalendar
│   ├── js/
│   │   ├── app.js, bootstrap.js, echo.js
│   │   ├── contratos.js, contratos-detalhes-bulk.js, contratos-upload.js
│   │   ├── pregoes.js, pregao-chat.js, pregao-checklist-pdf.js
│   │   ├── notifications-nav.js
│   │   └── delete-confirm.js
│   └── views/
│       ├── admin/users/          # CRUD de utilizadores
│       ├── auth/                 # Breeze auth views
│       ├── components/           # 22 componentes Blade (ver secção 5)
│       ├── contratos/            # Módulo contratos/licitações
│       ├── layouts/              # app.blade.php, guest.blade.php, navigation.blade.php
│       ├── pregoes/              # Módulo pregões
│       ├── profile/              # Edição de perfil
│       └── dashboard.blade.php
│
├── routes/
│   ├── web.php                   # Rotas principais (sem api.php)
│   ├── auth.php                  # Rotas Breeze
│   ├── channels.php              # Reverb/Broadcasting
│   └── console.php
│
└── vite.config.js
```

---

## 3. Autenticação e Hierarquia de Utilizadores

### Mecanismo de Autenticação

- **Driver:** sessão (`web` guard, padrão Laravel)
- **Scaffolding:** Laravel Breeze (sem API tokens, sem Sanctum/Passport)
- **Email verification:** obrigatória em todas as rotas protegidas (middleware `verified`)
- **Sessão:** regenerada após login (comportamento padrão Breeze)
- **Nenhum middleware custom** em `app/Http/Middleware/`; tudo via Spatie + `authorize()` nos controllers

```php
// config/auth.php (simplificado)
'defaults' => ['guard' => 'web', 'passwords' => 'users'],
'guards'   => ['web' => ['driver' => 'session', 'provider' => 'users']],
'providers'=> ['users' => ['driver' => 'eloquent', 'model' => User::class]],
```

### Modelo User

```php
// app/Models/User.php
class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;  // HasRoles = Spatie

    protected $fillable = ['name', 'email', 'cod_vendedor', 'password'];
    // cod_vendedor: código de vendedor do sistema legado (opcional)
}
```

### Papéis (`app/Support/Auth/LicitacaoRole.php`)

```php
final class LicitacaoRole
{
    const ADMIN      = 'admin';       // Gestão de utilizadores + tudo
    const PRESIDENCIA = 'presidencia'; // Acesso total a pregões + contratos
    const DIRECAO    = 'direcao';     // Idem presidência
    const GESTAO     = 'gestao';      // Pregões (sem delete/import/decide) + contratos (sem delete)
    const OPERACAO   = 'operacao';    // Só view/create/update pregões + notificações/chat view
}
```

### Matriz de Permissões Completa

#### Pregões

| Permissão | admin | presidência | direção | gestão | operação |
|---|:---:|:---:|:---:|:---:|:---:|
| `pregoes.view` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `pregoes.create` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `pregoes.update` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `pregoes.delete` | ✓ | ✓ | ✓ | ✓ | — |
| `pregoes.import` | ✓ | ✓ | ✓ | ✓ | — |
| `pregoes.view_notifications` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `pregoes.chat.view` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `pregoes.chat.post` | ✓ | ✓ | ✓ | ✓ | — |
| `pregoes.decide_participacao` | ✓ | ✓ | ✓ | — | — |

#### Contratos

| Permissão | admin | presidência | direção | gestão | operação |
|---|:---:|:---:|:---:|:---:|:---:|
| `contratos.view` | ✓ | ✓ | ✓ | ✓ | — |
| `contratos.create` | ✓ | ✓ | ✓ | ✓ | — |
| `contratos.update` | ✓ | ✓ | ✓ | ✓ | — |
| `contratos.delete` | ✓ | ✓ | ✓ | — | — |

#### Administração

| Permissão | admin | todos os outros |
|---|:---:|:---:|
| `users.manage` | ✓ | — |

### Como criar a matriz (seeder)

```php
// database/seeders/RoleAndPermissionSeeder.php
// Chamar: php artisan db:seed --class=RoleAndPermissionSeeder

RoleAndPermissionSeeder::syncPregaoPermissionMatrix();    // cria permissões pregões
RoleAndPermissionSeeder::syncContratosPermissionMatrix(); // adiciona permissões contratos

// Depois criar utilizadores com:
$user->syncRoles([$roleDirecao]);
```

### Autorização nos Controllers

```php
// Exemplo em PregaoController
public function destroy(Pregao $pregao)
{
    $this->authorize('delete', $pregao);  // → PregaoPolicy::delete()
    $pregao->delete();
    return redirect()->route('pregoes.index');
}
```

```php
// Exemplo em PregaoPolicy
public function delete(User $user, Pregao $pregao): bool
{
    return $user->can(PregaoPermissions::DELETE);
}
```

### Nas Views Blade

```blade
@can('pregoes.view')
    <x-nav-link :href="route('pregoes.index')">Pregões</x-nav-link>
@endcan

@can('users.manage')
    <x-nav-link :href="route('admin.users.index')">Utilizadores</x-nav-link>
@endcan
```

---

## 4. Layout e Design Frontend

### Framework CSS

**Tailwind CSS v3** com plugin `@tailwindcss/forms`. Alpine.js v3 para interactividade.

### Fonte

**Figtree** (Google/Bunny Fonts) — pesos 400, 500, 600. Declarada em `tailwind.config.js`:

```js
fontFamily: { sans: ['Figtree', ...defaultTheme.fontFamily.sans] }
```

Carregada via `<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap">`.

### Design Tokens — Paleta Completa

Ficheiro canónico: `resources/css/design-tokens.css`. **Proibido** usar hex/rgb fora deste ficheiro.

```css
:root {
  /* Superfícies */
  --licit-bg-page:        #eef1f6;   /* fundo geral da página */
  --licit-bg-subtle:      #e4e9f2;   /* fundo ligeiramente mais escuro */
  --licit-surface:        #ffffff;   /* cartões, navbar, painéis */
  --licit-surface-raised: #f7f9fc;   /* cabeçalhos de painéis, hover de linhas */
  --licit-border:         #d5dde8;   /* bordas padrão */
  --licit-border-strong:  #b8c4d4;   /* bordas de destaque */

  /* Texto */
  --licit-text:           #1e293b;   /* texto principal (slate-800) */
  --licit-text-muted:     #64748b;   /* texto secundário (slate-500) */
  --licit-text-inverse:   #f8fafc;   /* texto sobre fundo escuro */

  /* Marca — azul-acinzentado corporativo */
  --licit-primary:        #5a7a94;
  --licit-primary-hover:  #4a6578;
  --licit-primary-muted:  #c5d4e0;
  --licit-on-primary:     #f8fafc;   /* texto sobre botão primário */

  /* Acento — sage pastel (chips, badges, links secundários) */
  --licit-accent:         #8eb3a8;
  --licit-accent-hover:   #7a9e94;
  --licit-accent-bg:      #e4f0ec;
  --licit-on-accent:      #1a332b;

  /* Estados semânticos */
  --licit-success-bg:     #d4eddf;
  --licit-success-fg:     #14532d;
  --licit-success-border: #a8d4b8;

  --licit-warning-bg:     #fff1d6;
  --licit-warning-fg:     #7c4a00;
  --licit-warning-border: #f5d48a;

  --licit-danger-bg:      #fde2e7;
  --licit-danger-fg:      #8f1d35;
  --licit-danger-border:  #f5b5c1;

  --licit-info-bg:        #e0ebf7;
  --licit-info-fg:        #1e3a5f;
  --licit-info-border:    #b8cce8;

  /* Foco e overlay */
  --licit-ring:           #5a7a94;
  --licit-ring-offset:    #ffffff;
  --licit-scrim:          rgb(30 41 59 / 0.35);

  /* Cabeçalho de página (barra abaixo da navbar) */
  --licit-page-heading-bg: #3d5166;
  --licit-page-heading-fg: #f8fafc;

  /* Gráficos */
  --licit-chart-1: #5a7a94;
  --licit-chart-2: #8eb3a8;
  --licit-chart-3: #9aacd4;
  --licit-chart-4: #c4a8c4;
  --licit-chart-grid: #e4e9f2;
}
```

### Integração Tailwind → Tokens

`resources/css/tailwind.theme.extend.colors.cjs` mapeia os tokens a classes utilitárias. Em `tailwind.config.js`:

```js
// tailwind.config.js
import { createRequire } from 'module';
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const require = createRequire(import.meta.url);
const licitColors = require('./resources/css/tailwind.theme.extend.colors.cjs');

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: licitColors,           // { licit: { page, surface, primary, ... } }
            fontFamily: { sans: ['Figtree', ...defaultTheme.fontFamily.sans] },
        },
    },
    plugins: [forms],
};
```

**Classes Tailwind geradas:** `bg-licit-page`, `bg-licit-surface`, `text-licit-text`, `text-licit-muted`, `bg-licit-primary`, `text-licit-on-primary`, `border-licit-border`, `bg-licit-danger-bg`, `text-licit-danger-fg`, etc.

### Layout Base

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-licit-text">
    <div class="min-h-screen bg-licit-page">
        @include('layouts.navigation')
        <main class="w-full min-w-0 px-3 pt-4 sm:px-4 lg:px-6">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
```

### CSS Entry Point

```css
/* resources/css/app.css */
@import "./design-tokens.css";   /* SEMPRE primeiro */

@tailwind base;
@tailwind components;
@tailwind utilities;

@layer utilities {
    [x-cloak] { display: none !important; }
}

@layer base {
    html { @apply scroll-smooth; }
}
```

### Vite Config

```js
// vite.config.js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/contratos.js',
                'resources/js/contratos-detalhes-bulk.js',
                'resources/js/contratos-upload.js',
            ],
            refresh: true,
        }),
    ],
});
```

JS adicional por página (pregoes.js, etc.) é carregado via `@vite` inline nas views que precisam.

---

## 5. Navegação

### Estrutura da Navbar

A navbar (`layouts/navigation.blade.php`) é **horizontal**, fixada ao topo, com:

- **Logo** à esquerda (link para dashboard)
- **Links principais** no centro-esquerda: Dashboard · Pregões · Contratos (dropdown se tiver AVN) · Utilizadores
- **Lado direito:** sino de notificações + dropdown do utilizador (nome, Profile, Logout)
- **Mobile:** hamburger que expande os links verticalmente com `x-data="{ open: false }"` (Alpine)

```blade
<nav x-data="{ open: false }" class="border-b border-licit-border bg-licit-surface">
    <div class="w-full px-3 sm:px-4 lg:px-6">
        <div class="flex h-16 justify-between">
            <!-- Logo + links desktop -->
            <div class="flex sm:items-center">
                <a href="{{ route('dashboard') }}"><x-application-logo /></a>
                <div class="hidden sm:flex sm:items-center sm:gap-8 sm:ms-10">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                    @can('pregoes.view')
                        <x-nav-link :href="route('pregoes.index')">Pregões</x-nav-link>
                    @endcan
                    @can('contratos.view')
                        {{-- Dropdown se tiver acesso AVN, link simples caso contrário --}}
                    @endcan
                    @can('users.manage')
                        <x-nav-link :href="route('admin.users.index')">Utilizadores</x-nav-link>
                    @endcan
                </div>
            </div>
            <!-- Notificações + perfil -->
            <div class="hidden sm:flex sm:items-center sm:gap-2">
                @can('pregoes.view_notifications')
                    <x-licit.notification-bell />
                @endcan
                <x-dropdown><!-- Profile / Logout --></x-dropdown>
            </div>
        </div>
    </div>
</nav>
```

**Estilo do link activo:** `border-b-2 border-licit-primary text-licit-text` (linha inferior na cor primária).
**Estilo do link inactivo:** `border-b-2 border-transparent text-licit-muted hover:border-licit-border hover:text-licit-text`.

---

## 6. Componentes Reutilizáveis

### `<x-licit.panel>` — Painel / Card

```blade
{{-- Componente: resources/views/components/licit/panel.blade.php --}}
@props(['title' => null, 'padding' => true])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg border border-licit-border bg-licit-surface shadow-sm']) }}>
    @if ($title)
        <div class="border-b border-licit-border bg-licit-surface-raised px-4 py-3 sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-sm font-semibold text-licit-text">{{ $title }}</h2>
                @isset($headerActions)
                    <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $headerActions }}</div>
                @endisset
            </div>
        </div>
    @endif
    <div class="{{ $padding ? 'p-4 sm:p-6' : '' }}">{{ $slot }}</div>
</div>
```

**Uso:**
```blade
<x-licit.panel title="Lista de pregões">
    <x-slot name="headerActions">
        <x-primary-button>Novo</x-primary-button>
    </x-slot>
    {{-- conteúdo --}}
</x-licit.panel>
```

### `<x-licit.stat-card>` — Card de Estatística

```blade
@props(['label', 'value'])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-licit-border bg-licit-surface-raised px-4 py-3']) }}>
    <p class="text-xs font-medium uppercase tracking-wide text-licit-muted">{{ $label }}</p>
    <p class="mt-1 text-2xl font-semibold tabular-nums text-licit-text">{{ $value }}</p>
</div>
```

**Uso:**
```blade
<x-licit.stat-card label="Total Pregões" value="{{ $total }}" />
```

### `<x-primary-button>` — Botão Primário

```blade
<button {{ $attributes->merge(['type' => 'submit', 'class' =>
    'inline-flex items-center rounded-md bg-licit-primary px-4 py-2 text-xs font-semibold
     uppercase tracking-widest text-licit-on-primary transition duration-150 ease-in-out
     hover:bg-licit-primary-hover focus:bg-licit-primary-hover focus:outline-none
     focus:ring-2 focus:ring-licit-ring focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
```

### `<x-secondary-button>` — Botão Secundário

```blade
<button {{ $attributes->merge(['type' => 'button', 'class' =>
    'inline-flex items-center rounded-md border border-licit-border bg-licit-surface
     px-4 py-2 text-xs font-semibold uppercase tracking-widest text-licit-text
     shadow-sm transition duration-150 ease-in-out hover:bg-licit-surface-raised
     focus:outline-none focus:ring-2 focus:ring-licit-ring focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
```

### `<x-danger-button>` — Botão de Perigo

```blade
<button {{ $attributes->merge(['type' => 'submit', 'class' =>
    'inline-flex items-center rounded-md bg-licit-danger-fg px-4 py-2 text-xs
     font-semibold uppercase tracking-widest text-white shadow-sm transition
     duration-150 ease-in-out hover:opacity-90 focus:outline-none
     focus:ring-2 focus:ring-licit-ring focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
```

### `<x-text-input>` — Campo de Texto

```blade
<input {{ $attributes->merge(['class' =>
    'rounded-md border-licit-border bg-licit-surface text-licit-text shadow-sm
     focus:border-licit-ring focus:ring-licit-ring']) }}>
```

### `<x-input-label>` — Label de Campo

```blade
<label {{ $attributes }}>
    <span class="text-sm font-medium text-licit-text">{{ $value ?? $slot }}</span>
</label>
```

### `<x-input-error>` — Erro de Validação

```blade
@if ($messages)
    <ul {{ $attributes->merge(['class' => 'mt-1 text-sm text-licit-danger-fg space-y-1']) }}>
        @foreach ($messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
```

### `<x-modal>` — Modal (Alpine)

Usa `x-data`, `x-show`, `x-cloak`, backdrop com `--licit-scrim`.

### `<x-dropdown>` — Dropdown (Alpine)

```blade
<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">{{ $trigger }}</div>
    <div x-show="open" x-transition class="absolute z-50 mt-2 rounded-md border border-licit-border bg-licit-surface shadow-lg">
        {{ $content }}
    </div>
</div>
```

### `<x-licit.flash-messages>` — Mensagens Flash

Exibe `session('success')`, `session('error')`, `session('warning')` com as classes semânticas correspondentes:
- sucesso: `bg-licit-success-bg text-licit-success-fg border-licit-success-border`
- erro: `bg-licit-danger-bg text-licit-danger-fg border-licit-danger-border`

### `<x-nav-link>` — Link de Navegação

```blade
@props(['active'])
@php
$classes = $active ?? false
    ? 'inline-flex items-center border-b-2 border-licit-primary px-1 pt-1 text-sm font-medium
       leading-5 text-licit-text transition duration-150 ease-in-out focus:outline-none
       focus:border-licit-primary-hover'
    : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium
       leading-5 text-licit-muted transition duration-150 ease-in-out hover:border-licit-border
       hover:text-licit-text focus:outline-none focus:text-licit-text';
@endphp
<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
```

### Componentes Blade exclusivos de domínio

| Componente | Uso |
|---|---|
| `<x-pregao.detail-field>` | Campo de detalhe (label + valor) na página de show |
| `<x-pregao.detail-section>` | Secção agrupada no detalhe do pregão |
| `<x-pregao-pdf.module>` | Bloco para o PDF de checklist |
| `<x-licit.empty-state>` | Estado vazio em listagens |
| `<x-licit.loading-state>` | Spinner/estado de carregamento |
| `<x-licit.notification-bell>` | Sino com contador de notificações não lidas |

---

## 7. Padrão de Rotas

```php
// routes/web.php

// Rota pública
Route::get('/', fn() => view('welcome'));

// Dashboard (auth + email verificado)
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Grupo principal (auth + verificado)
Route::middleware(['auth', 'verified'])->group(function () {

    // Admin — apenas users.manage
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', AdminUserController::class)
            ->except(['show']);
        // GET  /admin/users          → admin.users.index
        // GET  /admin/users/create   → admin.users.create
        // POST /admin/users          → admin.users.store
        // GET  /admin/users/{id}/edit → admin.users.edit
        // PUT  /admin/users/{id}     → admin.users.update
        // DELETE /admin/users/{id}  → admin.users.destroy
    });

    // Notificações
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/unread', ...)->name('unread');
        Route::get('/chat', ...)->name('chat.index');
        Route::post('/chat/read-all', ...)->name('chat.read-all');
        Route::post('/{id}/read', ...)->name('read');
    });

    // Contratos / Licitações
    Route::prefix('contratos')->name('contratos.')->group(function () {
        Route::get('/', ...)->name('index');
        Route::get('/detalhes', ...)->name('detalhes');
        Route::get('/api/detalhes-fragment', ...)->name('detalhes.fragment');
        Route::get('/novo-gerenciador', ...)->name('gerenciadores.create');
        Route::post('/gerenciadores', ...)->name('gerenciadores.store');
        Route::post('/gerenciadores/excluir', ...)->name('gerenciadores.destroy');
        Route::post('/gerenciadores/excluir-lote', ...)->name('gerenciadores.destroy-bulk');
        Route::get('/nova-licitacao', ...)->name('licitacoes.create');
        Route::post('/licitacoes', ...)->name('licitacoes.store');
        Route::get('/upload', ...)->name('upload');
        Route::post('/upload', ...)->name('upload.store');
        Route::get('/importacao-base', ...)->name('import.database');
        Route::post('/importacao-base', ...)->name('import.database.store');
        Route::get('/arquivos', ...)->name('arquivos');
        Route::get('/arquivos/download', ...)->name('arquivos.download');
        Route::get('/licitacoes/{licitacao}/edit', ...)->name('licitacoes.edit');
        Route::post('/licitacoes/excluir-lote', ...)->name('licitacoes.destroy-bulk');
        Route::post('/licitacoes/{licitacao}/excluir', ...)->name('licitacoes.destroy');
        Route::post('/licitacoes/{licitacao}', ...)->name('licitacoes.update');
    });

    // Contratos AVN (sub-grupo especial de contratos)
    Route::prefix('contratos-avn')->name('contratos-avn.')->group(function () {
        Route::get('/', ...)->name('index');
        Route::get('/detalhes', ...)->name('detalhes');
        // ...
    });

    // Pregões
    Route::prefix('pregoes')->name('pregoes.')->group(function () {
        Route::get('/import', ...)->name('import.create');
        Route::post('/import', ...)->name('import.store');
        Route::get('/import/{pregaoImportRun}', ...)->name('import.show');
        Route::get('/', ...)->name('index');
        Route::post('/excluir-lote', ...)->name('destroy-bulk');
        Route::get('/calendario', ...)->name('calendario');
        Route::get('/filtros/situacoes', ...)->name('filtros.situacoes');
        Route::get('/filtros/ufs', ...)->name('filtros.ufs');
        Route::get('/filtros/meses', ...)->name('filtros.meses');
        Route::get('/notificacoes', ...)->name('notificacoes');
        Route::get('/create', ...)->name('create');
        Route::post('/', ...)->name('store');
        Route::get('/{pregao}/mensagens', ...)->name('messages.index');
        Route::post('/{pregao}/mensagens', ...)->name('messages.store');
        Route::post('/{pregao}/chat/mark-read', ...)->name('chat.mark-read');
        Route::get('/{pregao}/dados', ...)->name('dados');
        Route::get('/{pregao}/checklist.pdf', ...)->name('checklist-pdf');
        Route::post('/{pregao}/participacao-decisao', ...)->name('participacao-decisao.store');
        Route::get('/{pregao}/edit', ...)->name('edit');
        Route::get('/{pregao}', ...)->name('show');
        Route::put('/{pregao}', ...)->name('update');
        Route::delete('/{pregao}', ...)->name('destroy');
    });
});

// Perfil (só auth, sem verificação de email)
Route::middleware('auth')->group(function () {
    Route::get('/profile', ...)->name('profile.edit');
    Route::patch('/profile', ...)->name('profile.update');
    Route::delete('/profile', ...)->name('profile.destroy');
});

require __DIR__.'/auth.php';
```

**Middleware aplicado a rotas protegidas:** `['auth', 'verified']`
**Autorização dentro dos controllers:** `$this->authorize(...)` + Policies Spatie

---

## 8. Exemplos de Páginas

### Página de Formulário (Create) — Pregão

```blade
{{-- resources/views/pregoes/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a href="{{ route('pregoes.index') }}"
                   class="text-sm font-medium text-licit-primary hover:text-licit-primary-hover">
                    ← Voltar à agenda
                </a>
                <h2 class="mt-1 font-semibold text-xl text-licit-text">Novo pregão</h2>
            </div>
        </div>
    </x-slot>

    <div class="bg-licit-page py-8">
        <div class="mx-auto max-w-4xl">
            <x-licit.flash-messages />

            {{-- Card do formulário --}}
            <div class="rounded-lg border border-licit-border-strong bg-licit-surface p-6 shadow-sm">
                <form method="post" action="{{ route('pregoes.store') }}" class="space-y-6">
                    @csrf
                    @include('pregoes.form-fields', ['pregao' => null])

                    {{-- Acções --}}
                    <div class="flex flex-wrap justify-end gap-2 border-t border-licit-border pt-6">
                        <a href="{{ route('pregoes.index') }}"
                           class="inline-flex rounded-md border border-licit-border bg-licit-surface
                                  px-4 py-2 text-sm font-medium text-licit-text hover:bg-licit-surface-raised">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="inline-flex rounded-md bg-licit-primary px-4 py-2 text-sm
                                       font-medium text-licit-on-primary hover:bg-licit-primary-hover">
                            Criar pregão
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
```

### Estrutura típica de uma Página de Listagem (Index)

```blade
<x-app-layout>
    {{-- Cabeçalho da página (barra escura corporativa) --}}
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-licit-text">Pregões</h2>
            @can('pregoes.create')
                <a href="{{ route('pregoes.create') }}">
                    <x-primary-button>Novo Pregão</x-primary-button>
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="space-y-4 pb-6">
        {{-- Mensagens flash --}}
        <x-licit.flash-messages />

        {{-- Linha de estatísticas --}}
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
            <x-licit.stat-card label="Total" :value="$stats['total']" />
            <x-licit.stat-card label="Este Mês" :value="$stats['mes_atual']" />
            {{-- ... --}}
        </div>

        {{-- Filtros --}}
        <x-licit.panel title="Filtros">
            <form method="GET" class="flex flex-wrap gap-3">
                <select name="mes" class="rounded-md border-licit-border text-sm text-licit-text">
                    <option value="">Todos os meses</option>
                    @foreach($meses as $mes)
                        <option value="{{ $mes }}" @selected($mes == request('mes'))>{{ $mes }}</option>
                    @endforeach
                </select>
                {{-- outros filtros --}}
                <x-primary-button type="submit">Filtrar</x-primary-button>
            </form>
        </x-licit.panel>

        {{-- Tabela --}}
        <x-licit.panel title="Resultados" :padding="false">
            <x-slot name="headerActions">
                @can('pregoes.import')
                    <a href="{{ route('pregoes.import.create') }}">
                        <x-secondary-button>Importar</x-secondary-button>
                    </a>
                @endcan
            </x-slot>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-licit-surface-raised">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold
                                                   uppercase tracking-wide text-licit-muted">
                                Número
                            </th>
                            {{-- mais colunas --}}
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-licit-border">
                        @forelse($pregoes as $pregao)
                            <tr class="hover:bg-licit-surface-raised transition-colors">
                                <td class="px-4 py-3 text-licit-text">{{ $pregao->numero }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="99" class="px-4 py-8">
                                <x-licit.empty-state />
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Paginação --}}
            <div class="border-t border-licit-border px-4 py-3">
                {{ $pregoes->withQueryString()->links() }}
            </div>
        </x-licit.panel>
    </div>
</x-app-layout>
```

### Padrão de Badges / Status

```blade
{{-- Badge de estado genérico --}}
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
             bg-licit-success-bg text-licit-success-fg border border-licit-success-border">
    Activo
</span>

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
             bg-licit-warning-bg text-licit-warning-fg border border-licit-warning-border">
    Pendente
</span>

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
             bg-licit-danger-bg text-licit-danger-fg border border-licit-danger-border">
    Cancelado
</span>

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
             bg-licit-info-bg text-licit-info-fg border border-licit-info-border">
    Em análise
</span>
```

---

## 9. Padrões de Código a Replicar

### Controller Padrão

```php
// Controller fino — lógica em services/actions
public function store(StorePregaoRequest $request): RedirectResponse
{
    $this->authorize('create', Pregao::class);

    $pregao = Pregao::create($request->validated());

    return redirect()
        ->route('pregoes.show', $pregao)
        ->with('success', 'Pregão criado com sucesso.');
}
```

### Form Request Padrão

```php
class StorePregaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(PregaoPermissions::CREATE);
    }

    public function rules(): array
    {
        return [
            'numero'   => ['required', 'string', 'max:100'],
            'orgao'    => ['required', 'string', 'max:255'],
            'situacao' => ['required', 'string', Rule::in($situacoesPermitidas)],
            // ...
        ];
    }
}
```

### Policy Padrão

```php
class PregaoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(PregaoPermissions::VIEW);
    }

    public function create(User $user): bool
    {
        return $user->can(PregaoPermissions::CREATE);
    }

    public function update(User $user, Pregao $pregao): bool
    {
        return $user->can(PregaoPermissions::UPDATE);
    }

    public function delete(User $user, Pregao $pregao): bool
    {
        return $user->can(PregaoPermissions::DELETE);
    }
}
```

### Constantes de Permissões

```php
// app/Support/Permissions/MinhaEntidadePermissions.php
final class MinhaEntidadePermissions
{
    public const VIEW   = 'minhaentidade.view';
    public const CREATE = 'minhaentidade.create';
    public const UPDATE = 'minhaentidade.update';
    public const DELETE = 'minhaentidade.delete';

    public static function all(): array
    {
        return [self::VIEW, self::CREATE, self::UPDATE, self::DELETE];
    }
}
```

---

## 10. Checklist para Novo Sistema com o Mesmo Look & Feel

### Setup

- [ ] `composer require laravel/breeze spatie/laravel-permission`
- [ ] `php artisan breeze:install blade`
- [ ] `npm install tailwindcss @tailwindcss/forms alpinejs`
- [ ] Copiar `resources/css/design-tokens.css` (tokens `--licit-*`)
- [ ] Copiar `resources/css/tailwind.theme.extend.colors.cjs`
- [ ] Actualizar `tailwind.config.js` com `licitColors` e fonte Figtree
- [ ] Actualizar `resources/css/app.css` para importar tokens primeiro

### Auth & Permissões

- [ ] Criar `app/Support/Auth/MeuSistemaRole.php` com constantes dos papéis
- [ ] Criar `app/Support/Permissions/*.php` com constantes das permissões
- [ ] Criar `database/seeders/RoleAndPermissionSeeder.php` com a matriz
- [ ] Adicionar `HasRoles` ao modelo `User`
- [ ] Criar Policies para cada modelo
- [ ] Usar `$this->authorize(...)` em todos os controllers

### Layout & Componentes

- [ ] Criar `resources/views/layouts/app.blade.php` (corpo `bg-licit-page`, texto `text-licit-text`)
- [ ] Criar `resources/views/layouts/navigation.blade.php` (navbar `bg-licit-surface border-b border-licit-border`)
- [ ] Criar componentes `licit/panel`, `licit/stat-card`, `licit/flash-messages`, `licit/empty-state`
- [ ] Criar componentes de formulário: `text-input`, `input-label`, `input-error`
- [ ] Criar `primary-button`, `secondary-button`, `danger-button` com classes `licit-*`

### Tabelas

- [ ] `<thead>` com `bg-licit-surface-raised`
- [ ] `<th>` com `text-xs font-semibold uppercase tracking-wide text-licit-muted`
- [ ] Linhas `<tr>` com `hover:bg-licit-surface-raised transition-colors`
- [ ] Separadores `divide-y divide-licit-border`

### Formulários

- [ ] Fundo da página: `bg-licit-page py-8`
- [ ] Card do form: `rounded-lg border border-licit-border-strong bg-licit-surface p-6 shadow-sm`
- [ ] Secções internas: `space-y-6`
- [ ] Rodapé das acções: `flex justify-end gap-2 border-t border-licit-border pt-6`
