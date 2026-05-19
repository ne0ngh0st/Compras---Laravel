<?php

namespace App\Support\Permissions;

final class ProdutoPermissions
{
    const VIEW       = 'produtos.view';
    const VIEW_TODOS = 'produtos.view_todos';
    const CREATE     = 'produtos.create';
    const UPDATE     = 'produtos.update';
    const DELETE     = 'produtos.delete';
    const IMPORT     = 'produtos.import';
    const ASSIGN     = 'produtos.assign_comprador';

    public static function all(): array
    {
        return [
            self::VIEW, self::VIEW_TODOS, self::CREATE,
            self::UPDATE, self::DELETE, self::IMPORT, self::ASSIGN,
        ];
    }
}
