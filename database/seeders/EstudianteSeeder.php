<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Estudiante;

class EstudianteSeeder extends Seeder
{
    public function run(): void
    {
        Estudiante::create(['Nombre' => 'Juan', 'Apellido' => 'Pérez', 'Semestre' => 3]);
        Estudiante::create(['Nombre' => 'María', 'Apellido' => 'López', 'Semestre' => 5]);
        Estudiante::create(['Nombre' => 'Carlos', 'Apellido' => 'Gómez', 'Semestre' => 1]);
    }
}
