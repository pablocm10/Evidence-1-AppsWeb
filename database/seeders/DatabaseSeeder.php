<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
// 1. Crear los Roles (Departamentos)
    $roles = ['Admin', 'Sales', 'Purchasing', 'Warehouse', 'Route'];
    foreach ($roles as $role) {
        \App\Models\Role::create(['name' => $role]);
    }

    // 2. Crear el Usuario Administrador inicial
    \App\Models\User::create([
        'name' => 'Admin Halcon',
        'email' => 'admin@halcon.com',
        'password' => bcrypt('password123'),
        'role_id' => 1, // El ID 1 es Admin
        'is_active' => true,
    ]);
    }
}
