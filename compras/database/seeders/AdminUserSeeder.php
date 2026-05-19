<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Auth\ComprasRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@autopel.com'],
            [
                'name'              => 'Administrador',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->syncRoles([ComprasRole::ADMIN]);

        $this->command->info("Admin criado: admin@autopel.com / password");
    }
}
