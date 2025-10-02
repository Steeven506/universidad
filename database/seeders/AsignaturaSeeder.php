<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create(['nombre_asignatura' => 'Álgebra', 'creditos' => 3]);
        Asignatura::create(['nombre_asignatura' => 'Programación I', 'creditos' => 4]);
        Asignatura::create(['nombre_asignatura' => 'Historia Universal', 'creditos' => 2]);
    }
}
