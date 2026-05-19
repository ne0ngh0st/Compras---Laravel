<?php

namespace App\Support\Auth;

final class ComprasRole
{
    const ADMIN        = 'admin';
    const GESTOR       = 'gestor';
    const COMPRADOR    = 'comprador';
    const VISUALIZADOR = 'visualizador';

    public static function all(): array
    {
        return [self::ADMIN, self::GESTOR, self::COMPRADOR, self::VISUALIZADOR];
    }

    public static function labels(): array
    {
        return [
            self::ADMIN        => 'Administrador',
            self::GESTOR       => 'Gestor',
            self::COMPRADOR    => 'Comprador',
            self::VISUALIZADOR => 'Visualizador',
        ];
    }

    public static function label(string $role): string
    {
        return self::labels()[$role] ?? ucfirst($role);
    }
}
