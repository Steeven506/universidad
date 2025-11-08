<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class SecretariaController extends Controller
{
    /**
     * Muestra el panel de secretaria.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $totalHorarios = Horario::count();
        $horariosHoy = Horario::where('dia', $this->getDiaActual())->count();
        
        return view('secretaria.dashboard', compact('totalHorarios', 'horariosHoy'));
    }

    /**
     * Obtiene el día actual en español.
     *
     * @return string
     */
    private function getDiaActual()
    {
        $dias = [
            'Monday' => 'Lunes',
            'Tuesday' => 'Martes',
            'Wednesday' => 'Miércoles',
            'Thursday' => 'Jueves',
            'Friday' => 'Viernes',
            'Saturday' => 'Sábado',
            'Sunday' => 'Domingo'
        ];
        
        return $dias[date('l')] ?? 'Lunes';
    }
}
