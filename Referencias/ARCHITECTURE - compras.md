# Documentação de Arquitectura — Sistema de Compras

> **Propósito:** plano completo de construção do sistema de gestão de compras da Autopel.
> Baseado na arquitectura do Sistema de Licitações. Produzido em 19/05/2026.

---

## 1. Stack e Versões

### Backend

| Tecnologia | Versão / Pacote |
|---|---|
| PHP | `^8.2` |
| Laravel Framework | `^12.0` |
| Laravel Breeze | `^2.4` (auth scaffolding) |
| Spatie Laravel Permission | `^6.10` (roles + permissões) |
| barryvdh/laravel-dompdf | `^3.1` (exportação PDF) |
| phpoffice/phpspreadsheet | `^5.7` (import/export Excel) |
| Laravel Tinker | `^2.10.1` |

### Frontend

| Tecnologia | Versão |
|---|---|
| Vite | `^7.0` |
| Tailwind CSS | `^3.1.0` |
| `@tailwindcss/forms` | `^0.5.2` |
| Alpine.js | `^3.4.2` |
| Axios | `^1.11.0` |

**Template engine:** Laravel Blade (sem Inertia nem Livewire).

### Base de Dados

| Ambiente | Motor |
|---|---|
| Local (dev) | MySQL 8+ / MariaDB 10.6+ |
| Produção (futuro) | Amazon RDS for MySQL (AWS) |

> **Nota AWS:** preparar o projecto desde o início para deploy em AWS Elastic Beanstalk ou EC2.
> Variáveis de ambiente via `.env` / AWS Parameter Store. Storage via S3 (futuramente).

---

## 2. Estrutura de Pastas

```
compras/
├── app/
│   ├── Actions/                  # Acções de domínio (ex: CriarPedidoAction)
│   ├── Enums/                    # StatusPedido, NivelRuptura
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # UserController (CRUD utilizadores)
│   │   │   ├── Auth/             # Breeze controllers
│   │   │   ├── DashboardController.php
│   │   │   ├── ProdutoController.php
│   │   │   ├── PedidoController.php
│   │   │   ├── FornecedorController.php
│   │   │   ├── RelatorioController.php
│   │   │   └── ProfileController.php
│   │   └── Requests/             # Form Requests por domínio
│   ├── Models/
│   │   ├── User.php
│   │   ├── Produto.php
│   │   ├── Fornecedor.php
│   │   ├── Pedido.php
│   │   ├── PedidoItem.php
│   │   └── EstoqueSnapshot.php
│   ├── Policies/
│   │   ├── ProdutoPolicy.php
│   │   ├── PedidoPolicy.php
│   │   ├── FornecedorPolicy.php
│   │   └── UserPolicy.php
│   ├── Services/
│   │   ├── Dashboard/            # DashboardOverviewService
│   │   ├── Estoque/              # RupturaService, EstoqueDiasService
│   │   └── Relatorio/            # ExportExcelService, ExportPdfService
│   └── Support/
│       ├── Auth/ComprasRole.php          # Constantes dos papéis
│       └── Permissions/                  # Constantes de permissões
│
├── config/
│   ├── auth.php
│   ├── compras.php               # Config específica da app
│   └── permission.php            # Config Spatie
│
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── RoleAndPermissionSeeder.php
│
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   ├── design-tokens.css              # Variáveis --compras-* (ÚNICA FONTE DE CORES)
│   │   └── tailwind.theme.extend.colors.cjs
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   ├── produtos.js
│   │   ├── pedidos.js
│   │   └── delete-confirm.js
│   └── views/
│       ├── admin/users/
│       ├── auth/
│       ├── components/
│       ├── dashboard.blade.php
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── guest.blade.php
│       │   └── navigation.blade.php
│       ├── produtos/
│       ├── pedidos/
│       ├── fornecedores/
│       ├── relatorios/
│       └── profile/
│
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── console.php
│
└── vite.config.js
```

---

## 3. Modelo de Dados

### Entidades Principais (baseadas no relatório Excel)

#### `users`
```sql
id, name, email, password, cod_comprador (varchar, código interno),
remember_token, email_verified_at, timestamps
```

#### `fornecedores`
```sql
id, nome (marca/fornecedor), codigo_interno (nullable),
observacoes (text, nullable), activo (boolean, default true), timestamps
```

#### `produtos`
```sql
id, codigo (varchar, ex: V12707, unique),
descricao (varchar 500),
fornecedor_id (FK → fornecedores),
subgrupo (varchar, ex: '214'),
user_id (FK → users, comprador responsável, nullable),
ponto_pedido (decimal, reorder point),
activo (boolean, default true),
timestamps
```

#### `estoque_snapshots`
```sql
id, produto_id (FK),
data_snapshot (date),
fisico (decimal),
reserva (decimal),
disponivel (decimal),
vend_prot (decimal),
ruptura (decimal),       -- negativo = em falta
med_contr (decimal),
med_venda (decimal),
total_media (decimal),
vlr_estoque (decimal),
est_dias (decimal),
ult_preco (decimal),
timestamps
```

#### `pedidos`
```sql
id, numero_pedido (varchar, ex: '103429', nullable até confirmação),
produto_id (FK),
user_id (FK → comprador que criou),
status (enum: rascunho, confirmado, em_transito, entregue, cancelado),
quantidade (decimal),
preco_compra (decimal),
valor_total (decimal, gerado),
dt_entrega (date, nullable),
observacoes (text, nullable),
timestamps
```

#### `pedido_items` *(para agrupamento futuro de vários produtos num pedido)*
> Inicialmente os pedidos são 1 produto / 1 pedido. Estrutura expansível.

---

## 4. Autenticação e Hierarquia de Utilizadores

### Mecanismo

- **Driver:** sessão (`web` guard, padrão Laravel)
- **Scaffolding:** Laravel Breeze (Blade)
- **Email verification:** obrigatória (`middleware verified`)
- **Permissões:** Spatie Laravel Permission

### Papéis — `app/Support/Auth/ComprasRole.php`

```php
final class ComprasRole
{
    const ADMIN       = 'admin';       // Gestão de utilizadores + tudo
    const GESTOR      = 'gestor';      // Acesso total, aprova pedidos, vê todos os compradores
    const COMPRADOR   = 'comprador';   // Gere os seus próprios produtos/pedidos
    const VISUALIZADOR = 'visualizador'; // Só leitura (direcção/presidência)
}
```

### Matriz de Permissões

#### Produtos

| Permissão | admin | gestor | comprador | visualizador |
|---|:---:|:---:|:---:|:---:|
| `produtos.view` | ✓ | ✓ | ✓ (só os seus) | ✓ |
| `produtos.create` | ✓ | ✓ | — | — |
| `produtos.update` | ✓ | ✓ | — | — |
| `produtos.delete` | ✓ | ✓ | — | — |
| `produtos.view_todos` | ✓ | ✓ | — | ✓ |
| `produtos.assign_comprador` | ✓ | ✓ | — | — |
| `produtos.import` | ✓ | ✓ | — | — |

#### Pedidos

| Permissão | admin | gestor | comprador | visualizador |
|---|:---:|:---:|:---:|:---:|
| `pedidos.view` | ✓ | ✓ | ✓ (só os seus) | ✓ |
| `pedidos.create` | ✓ | ✓ | ✓ | — |
| `pedidos.update` | ✓ | ✓ | ✓ (só rascunho) | — |
| `pedidos.delete` | ✓ | ✓ | — | — |
| `pedidos.view_todos` | ✓ | ✓ | — | ✓ |
| `pedidos.aprovar` | ✓ | ✓ | — | — |

#### Fornecedores

| Permissão | admin | gestor | comprador | visualizador |
|---|:---:|:---:|:---:|:---:|
| `fornecedores.view` | ✓ | ✓ | ✓ | ✓ |
| `fornecedores.create` | ✓ | ✓ | — | — |
| `fornecedores.update` | ✓ | ✓ | — | — |
| `fornecedores.delete` | ✓ | ✓ | — | — |

#### Administração

| Permissão | admin | todos os outros |
|---|:---:|:---:|
| `users.manage` | ✓ | — |

#### Relatórios

| Permissão | admin | gestor | comprador | visualizador |
|---|:---:|:---:|:---:|:---:|
| `relatorios.view` | ✓ | ✓ | ✓ (só os seus) | ✓ |
| `relatorios.export` | ✓ | ✓ | ✓ | — |

---

## 5. Design Tokens — Paleta de Cores

Mantém a mesma paleta do sistema de Licitações, com prefixo `--compras-*`.
Ficheiro canónico: `resources/css/design-tokens.css`.

```css
:root {
  /* Superfícies */
  --compras-bg-page:        #eef1f6;
  --compras-bg-subtle:      #e4e9f2;
  --compras-surface:        #ffffff;
  --compras-surface-raised: #f7f9fc;
  --compras-border:         #d5dde8;
  --compras-border-strong:  #b8c4d4;

  /* Texto */
  --compras-text:           #1e293b;
  --compras-text-muted:     #64748b;
  --compras-text-inverse:   #f8fafc;

  /* Marca — azul-acinzentado corporativo (igual ao licitações) */
  --compras-primary:        #5a7a94;
  --compras-primary-hover:  #4a6578;
  --compras-primary-muted:  #c5d4e0;
  --compras-on-primary:     #f8fafc;

  /* Acento — sage pastel */
  --compras-accent:         #8eb3a8;
  --compras-accent-hover:   #7a9e94;
  --compras-accent-bg:      #e4f0ec;
  --compras-on-accent:      #1a332b;

  /* Estados semânticos */
  --compras-success-bg:     #d4eddf;
  --compras-success-fg:     #14532d;
  --compras-success-border: #a8d4b8;

  --compras-warning-bg:     #fff1d6;
  --compras-warning-fg:     #7c4a00;
  --compras-warning-border: #f5d48a;

  --compras-danger-bg:      #fde2e7;
  --compras-danger-fg:      #8f1d35;
  --compras-danger-border:  #f5b5c1;

  --compras-info-bg:        #e0ebf7;
  --compras-info-fg:        #1e3a5f;
  --compras-info-border:    #b8cce8;

  /* Foco e overlay */
  --compras-ring:           #5a7a94;
  --compras-ring-offset:    #ffffff;
  --compras-scrim:          rgb(30 41 59 / 0.35);

  /* Cabeçalho de página */
  --compras-page-heading-bg: #3d5166;
  --compras-page-heading-fg: #f8fafc;

  /* Ruptura (estado crítico específico de compras) */
  --compras-ruptura-bg:     #fde2e7;
  --compras-ruptura-fg:     #8f1d35;
  --compras-ruptura-border: #f5b5c1;
}
```

---

## 6. Navegação

**Navbar horizontal**, fixada ao topo, igual ao sistema de Licitações.

### Links por papel

| Link | admin | gestor | comprador | visualizador |
|---|:---:|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ | ✓ |
| Produtos | ✓ | ✓ | ✓ | ✓ |
| Pedidos | ✓ | ✓ | ✓ | ✓ |
| Fornecedores | ✓ | ✓ | ✓ (só view) | ✓ (só view) |
| Relatórios | ✓ | ✓ | ✓ | ✓ |
| Utilizadores | ✓ | — | — | — |

---

## 7. Módulos — Fase 1 (MVP)

### Dashboard
- Cards de estatísticas globais: total produtos, em ruptura, pedidos em aberto, valor total estoque
- Tabela de alertas: produtos com `ruptura < 0` ordenados por criticidade
- Para comprador: mostra apenas os seus produtos
- Para gestor/admin: visão global com filtro por comprador

### Produtos
- Listagem com filtros: comprador, fornecedor, subgrupo, apenas em ruptura
- Colunas: Código · Descrição · Fornecedor · Comprador · Físico · Disponível · Ruptura · Dias Estoque · Último Preço
- Badge de ruptura (danger) quando `ruptura < 0`
- Detalhe do produto com histórico de snapshots de estoque
- Import via Excel (phpspreadsheet) — formato do relatório de revenda
- Atribuição de comprador responsável (gestor/admin)

### Pedidos
- Listagem com filtros: status, comprador, fornecedor, período
- Criar pedido a partir de um produto (pré-preenchido com dados do produto)
- Status: Rascunho → Confirmado → Em Trânsito → Entregue / Cancelado
- Campos: produto, fornecedor, quantidade, preço compra, data entrega prevista, observações
- Aprovação pelo gestor (status confirmado)

### Fornecedores
- CRUD simples: nome, código interno, observações, activo/inactivo
- Listagem de produtos associados

### Relatórios
- Relatório de compras por período (export Excel/PDF)
- Relatório de ruptura (produtos críticos)
- Relatório por comprador

### Utilizadores (admin)
- CRUD de utilizadores
- Atribuição de papel (role)
- Atribuição de produtos ao comprador (na ficha do utilizador ou na ficha do produto)

---

## 8. Padrão de Rotas

```php
// routes/web.php

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {

    // Admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

    // Produtos
    Route::prefix('produtos')->name('produtos.')->group(function () {
        Route::get('/', [ProdutoController::class, 'index'])->name('index');
        Route::get('/create', [ProdutoController::class, 'create'])->name('create');
        Route::post('/', [ProdutoController::class, 'store'])->name('store');
        Route::get('/{produto}', [ProdutoController::class, 'show'])->name('show');
        Route::get('/{produto}/edit', [ProdutoController::class, 'edit'])->name('edit');
        Route::put('/{produto}', [ProdutoController::class, 'update'])->name('update');
        Route::delete('/{produto}', [ProdutoController::class, 'destroy'])->name('destroy');
        Route::get('/import', [ProdutoController::class, 'importCreate'])->name('import.create');
        Route::post('/import', [ProdutoController::class, 'importStore'])->name('import.store');
    });

    // Pedidos
    Route::prefix('pedidos')->name('pedidos.')->group(function () {
        Route::get('/', [PedidoController::class, 'index'])->name('index');
        Route::get('/create', [PedidoController::class, 'create'])->name('create');
        Route::post('/', [PedidoController::class, 'store'])->name('store');
        Route::get('/{pedido}', [PedidoController::class, 'show'])->name('show');
        Route::get('/{pedido}/edit', [PedidoController::class, 'edit'])->name('edit');
        Route::put('/{pedido}', [PedidoController::class, 'update'])->name('update');
        Route::delete('/{pedido}', [PedidoController::class, 'destroy'])->name('destroy');
        Route::post('/{pedido}/aprovar', [PedidoController::class, 'aprovar'])->name('aprovar');
        Route::post('/{pedido}/cancelar', [PedidoController::class, 'cancelar'])->name('cancelar');
    });

    // Fornecedores
    Route::resource('fornecedores', FornecedorController::class);

    // Relatórios
    Route::prefix('relatorios')->name('relatorios.')->group(function () {
        Route::get('/', [RelatorioController::class, 'index'])->name('index');
        Route::get('/compras', [RelatorioController::class, 'compras'])->name('compras');
        Route::get('/ruptura', [RelatorioController::class, 'ruptura'])->name('ruptura');
        Route::get('/por-comprador', [RelatorioController::class, 'porComprador'])->name('por-comprador');
        Route::get('/export', [RelatorioController::class, 'export'])->name('export');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
```

---

## 9. Componentes Blade a Criar

Prefixo `x-compras.*` — estrutura e comportamento idênticos ao sistema de Licitações.

| Componente | Equivalente licitações | Descrição |
|---|---|---|
| `<x-compras.panel>` | `<x-licit.panel>` | Card/painel com título e headerActions |
| `<x-compras.stat-card>` | `<x-licit.stat-card>` | Card de métrica (label + valor) |
| `<x-compras.flash-messages>` | `<x-licit.flash-messages>` | Alertas de sessão |
| `<x-compras.empty-state>` | `<x-licit.empty-state>` | Estado vazio em listagens |
| `<x-compras.ruptura-badge>` | — | Badge específico de ruptura (danger) |
| `<x-compras.status-badge>` | — | Badge de status de pedido |
| `<x-primary-button>` | igual | Botão primário `bg-compras-primary` |
| `<x-secondary-button>` | igual | Botão secundário |
| `<x-danger-button>` | igual | Botão de perigo |
| `<x-text-input>` | igual | Input de texto |
| `<x-input-label>` | igual | Label de campo |
| `<x-input-error>` | igual | Erro de validação |
| `<x-modal>` | igual | Modal Alpine.js |
| `<x-dropdown>` | igual | Dropdown Alpine.js |

---

## 10. Padrões de Código

### Constantes de Permissões (exemplo)

```php
// app/Support/Permissions/ProdutoPermissions.php
final class ProdutoPermissions
{
    const VIEW        = 'produtos.view';
    const VIEW_TODOS  = 'produtos.view_todos';
    const CREATE      = 'produtos.create';
    const UPDATE      = 'produtos.update';
    const DELETE      = 'produtos.delete';
    const IMPORT      = 'produtos.import';
    const ASSIGN      = 'produtos.assign_comprador';

    public static function all(): array
    {
        return [self::VIEW, self::VIEW_TODOS, self::CREATE,
                self::UPDATE, self::DELETE, self::IMPORT, self::ASSIGN];
    }
}
```

### Controller (padrão thin)

```php
public function store(StorePedidoRequest $request): RedirectResponse
{
    $this->authorize('create', Pedido::class);

    $pedido = Pedido::create($request->validated());

    return redirect()
        ->route('pedidos.show', $pedido)
        ->with('success', 'Pedido criado com sucesso.');
}
```

### Filtro de scope por comprador (Products visíveis)

```php
// Em ProdutoController::index()
$query = Produto::query()->with(['fornecedor', 'user']);

if (! auth()->user()->can(ProdutoPermissions::VIEW_TODOS)) {
    // comprador só vê os seus
    $query->where('user_id', auth()->id());
}
```

---

## 11. Fases de Desenvolvimento

### Fase 1 — Base (actual)
- [ ] Instalação e configuração do projecto Laravel + Breeze
- [ ] Design tokens + Tailwind config + componentes base
- [ ] Layout (app.blade.php + navigation.blade.php)
- [ ] Autenticação (login, logout, perfil)
- [ ] Roles e permissões (seeder completo)
- [ ] CRUD de Utilizadores (admin)
- [ ] Dashboard esqueleto
- [ ] Página de login com visual final

### Fase 2 — Produtos e Fornecedores
- [ ] CRUD de Fornecedores
- [ ] CRUD de Produtos
- [ ] Import de produtos via Excel (formato do relatório de revenda)
- [ ] Atribuição de comprador a produto
- [ ] Dashboard com alertas de ruptura

### Fase 3 — Pedidos
- [ ] CRUD de Pedidos
- [ ] Fluxo de status (rascunho → aprovação → entrega)
- [ ] Filtros e paginação avançada

### Fase 4 — Relatórios e Export
- [ ] Relatório de ruptura
- [ ] Relatório por comprador
- [ ] Export Excel / PDF

### Fase 5 — Deploy AWS
- [ ] Docker / Dockerfile
- [ ] AWS Elastic Beanstalk ou EC2 + RDS MySQL
- [ ] S3 para storage de ficheiros
- [ ] CI/CD (GitHub Actions)
- [ ] Variáveis via AWS Parameter Store / Secrets Manager

---

## 12. Checklist de Setup (Fase 1)

```bash
# 1. Criar projecto
composer create-project laravel/laravel compras
cd compras

# 2. Pacotes backend
composer require laravel/breeze spatie/laravel-permission barryvdh/laravel-dompdf phpoffice/phpspreadsheet

# 3. Breeze (Blade)
php artisan breeze:install blade

# 4. Pacotes frontend
npm install @tailwindcss/forms alpinejs

# 5. Configurar .env (DB local MySQL)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=compras
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Migrations + Seeder
php artisan migrate
php artisan db:seed --class=RoleAndPermissionSeeder

# 7. Dev
npm run dev
php artisan serve
```

---

## 13. Variáveis de Ambiente (.env relevante)

```env
APP_NAME="Compras Autopel"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=compras
DB_USERNAME=root
DB_PASSWORD=

# Futuro AWS
# DB_HOST=compras.xxxx.rds.amazonaws.com
# AWS_ACCESS_KEY_ID=
# AWS_SECRET_ACCESS_KEY=
# AWS_DEFAULT_REGION=sa-east-1
# AWS_BUCKET=compras-autopel-storage
```
