<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Docente;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        Docente::create(['Nombre' => 'Ana', 'Apellido' => 'Ramírez', 'Especialidad' => 'Matemáticas']);
        Docente::create(['Nombre' => 'Pedro', 'Apellido' => 'Martínez', 'Especialidad' => 'Programación']);
        Docente::create(['Nombre' => 'Laura', 'Apellido' => 'Hernández', 'Especialidad' => 'Historia']);
    }
}
