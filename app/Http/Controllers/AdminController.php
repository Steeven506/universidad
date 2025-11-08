<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Muestra el panel de administración.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $totalUsuarios = User::count();
        $totalAdmins = User::whereHas('role', function($query) {
            $query->where('name', 'admin');
        })->count();
        $totalSecretarias = User::whereHas('role', function($query) {
            $query->where('name', 'secretaria');
        })->count();
        $totalEstudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->count();

        return view('admin.dashboard', compact('totalUsuarios', 'totalAdmins', 'totalSecretarias', 'totalEstudiantes'));
    }

    /**
     * Muestra la lista de usuarios.
     *
     * @return \Illuminate\View\View
     */
    public function usuarios()
    {
        $usuarios = User::with('role')->paginate(10);
        return view('admin.usuarios.index', compact('usuarios'));
    }
}
