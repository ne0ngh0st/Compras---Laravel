<?php

namespace App\Support\Permissions;

final class PedidoPermissions
{
    const VIEW       = 'pedidos.view';
    const VIEW_TODOS = 'pedidos.view_todos';
    const CREATE     = 'pedidos.create';
    const UPDATE     = 'pedidos.update';
    const DELETE     = 'pedidos.delete';
    const APROVAR    = 'pedidos.aprovar';

    public static function all(): array
    {
        return [
            self::VIEW, self::VIEW_TODOS, self::CREATE,
            self::UPDATE, self::DELETE, self::APROVAR,
        ];
    }
}
