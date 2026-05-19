<?php

namespace Database\Seeders;

use App\Support\Auth\ComprasRole;
use App\Support\Permissions\FornecedorPermissions;
use App\Support\Permissions\PedidoPermissions;
use App\Support\Permissions\ProdutoPermissions;
use App\Support\Permissions\RelatorioPermissions;
use App\Support\Permissions\UserPermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Criar todas as permissões ────────────────────────────────────────
        $allPermissions = array_merge(
            ProdutoPermissions::all(),
            PedidoPermissions::all(),
            FornecedorPermissions::all(),
            RelatorioPermissions::all(),
            UserPermissions::all(),
        );

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Criar roles ──────────────────────────────────────────────────────
        $admin        = Role::firstOrCreate(['name' => ComprasRole::ADMIN]);
        $gestor       = Role::firstOrCreate(['name' => ComprasRole::GESTOR]);
        $comprador    = Role::firstOrCreate(['name' => ComprasRole::COMPRADOR]);
        $visualizador = Role::firstOrCreate(['name' => ComprasRole::VISUALIZADOR]);

        // ── Atribuir permissões — Admin (tudo) ───────────────────────────────
        $admin->syncPermissions($allPermissions);

        // ── Gestor ───────────────────────────────────────────────────────────
        $gestor->syncPermissions([
            ProdutoPermissions::VIEW,
            ProdutoPermissions::VIEW_TODOS,
            ProdutoPermissions::CREATE,
            ProdutoPermissions::UPDATE,
            ProdutoPermissions::DELETE,
            ProdutoPermissions::IMPORT,
            ProdutoPermissions::ASSIGN,
            PedidoPermissions::VIEW,
            PedidoPermissions::VIEW_TODOS,
            PedidoPermissions::CREATE,
            PedidoPermissions::UPDATE,
            PedidoPermissions::DELETE,
            PedidoPermissions::APROVAR,
            FornecedorPermissions::VIEW,
            FornecedorPermissions::CREATE,
            FornecedorPermissions::UPDATE,
            FornecedorPermissions::DELETE,
            RelatorioPermissions::VIEW,
            RelatorioPermissions::EXPORT,
        ]);

        // ── Comprador ────────────────────────────────────────────────────────
        $comprador->syncPermissions([
            ProdutoPermissions::VIEW,
            PedidoPermissions::VIEW,
            PedidoPermissions::CREATE,
            PedidoPermissions::UPDATE,
            FornecedorPermissions::VIEW,
            RelatorioPermissions::VIEW,
            RelatorioPermissions::EXPORT,
        ]);

        // ── Visualizador ─────────────────────────────────────────────────────
        $visualizador->syncPermissions([
            ProdutoPermissions::VIEW,
            ProdutoPermissions::VIEW_TODOS,
            PedidoPermissions::VIEW,
            PedidoPermissions::VIEW_TODOS,
            FornecedorPermissions::VIEW,
            RelatorioPermissions::VIEW,
        ]);

        $this->command->info('Roles e permissões criados com sucesso.');
    }
}
