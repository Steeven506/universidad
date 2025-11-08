<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'estudiante', 'created_at' => now(), 'updated_at' => now()],
        ];

        // Verificar si los roles ya existen
        $existingRoles = Role::whereIn('name', ['admin', 'estudiante'])->count();
        
        if ($existingRoles === 0) {
            Role::insert($roles);
            $this->command->info('Roles creados exitosamente.');
        } else {
            $this->command->info('Los roles ya existen en la base de datos.');
        }
    }
}
