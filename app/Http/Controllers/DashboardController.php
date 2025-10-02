<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Docente;
use App\Models\Asignatura;
use App\Models\Horario;

class DashboardController extends Controller
{
    public function index()
    {
        $estudiantesCount = Estudiante::count();
        $docentesCount = Docente::count();
        $asignaturasCount = Asignatura::count();
        $horariosCount = Horario::count();

        return view('dashboard', compact('estudiantesCount', 'docentesCount', 'asignaturasCount', 'horariosCount'));
    }
}
