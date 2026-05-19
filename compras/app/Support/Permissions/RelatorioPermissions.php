<?php

namespace App\Support\Permissions;

final class RelatorioPermissions
{
    const VIEW   = 'relatorios.view';
    const EXPORT = 'relatorios.export';

    public static function all(): array
    {
        return [self::VIEW, self::EXPORT];
    }
}
