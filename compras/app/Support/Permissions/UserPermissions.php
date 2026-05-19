<?php

namespace App\Support\Permissions;

final class UserPermissions
{
    const MANAGE = 'users.manage';

    public static function all(): array
    {
        return [self::MANAGE];
    }
}
