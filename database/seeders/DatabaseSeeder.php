<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Primero creamos los roles
            RoleSeeder::class,
            // Luego creamos el usuario administrador
            AdminUserSeeder::class,
            // Finalmente, los seeders de prueba
            EstudianteSeeder::class,
            DocenteSeeder::class,
            AsignaturaSeeder::class,
        ]);
    }
}
