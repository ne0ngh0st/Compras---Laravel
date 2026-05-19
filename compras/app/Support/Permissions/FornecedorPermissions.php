<?php

namespace App\Support\Permissions;

final class FornecedorPermissions
{
    const VIEW   = 'fornecedores.view';
    const CREATE = 'fornecedores.create';
    const UPDATE = 'fornecedores.update';
    const DELETE = 'fornecedores.delete';

    public static function all(): array
    {
        return [self::VIEW, self::CREATE, self::UPDATE, self::DELETE];
    }
}
