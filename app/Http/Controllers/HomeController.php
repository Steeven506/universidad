<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        if (auth()->user()->isSecretaria()) {
            return redirect()->route('secretaria.dashboard');
        }
        
        if (auth()->user()->isDocente()) {
            return redirect()->route('docente.horario');
        }
        
        return redirect()->route('estudiante.horario');
    }
}
