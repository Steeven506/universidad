<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar si el rol de administrador existe
        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $adminRole = Role::create(['name' => 'admin']);
            $this->command->info('Rol de administrador creado exitosamente.');
        }

        // Verificar si ya existe un usuario administrador
        $adminUser = User::where('email', 'admin@universidad.edu')->first();
        
        if (!$adminUser) {
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@universidad.edu',
                'password' => Hash::make('admin123'), // Contraseña por defecto: admin123
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]);
            
            $this->command->info('Usuario administrador creado exitosamente.');
            $this->command->info('Email: admin@universidad.edu');
            $this->command->info('Contraseña: admin123');
        } else {
            $this->command->info('El usuario administrador ya existe.');
        }
    }
}
