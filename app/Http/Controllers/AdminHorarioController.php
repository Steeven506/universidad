<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Estudiante;
use App\Models\Docente;
use App\Models\Asignatura;
use App\Models\User;
use Illuminate\Http\Request;

class AdminHorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with(['estudiante', 'docente', 'asignatura'])->get();
        return view('admin.horarios.index', compact('horarios'));
    }

    public function create()
    {
        $estudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->get(['id', 'name']);
        
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        $asignaturas = Asignatura::all(['id', 'nombre_asignatura', 'creditos']);
        
        return view('admin.horarios.create', compact('estudiantes', 'docentes', 'asignaturas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(Horario::rules());

        try {
            Horario::create($validated);
            $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
            return redirect()->route($route)
                ->with('success', 'Horario asignado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear el horario: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $horario = Horario::with(['docente', 'asignatura', 'estudiante'])->findOrFail($id);
        $estudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->get(['id', 'name']);
        $docentes = Docente::all();
        $asignaturas = Asignatura::all();
        
        return view('admin.horarios.edit', compact('horario', 'estudiantes', 'docentes', 'asignaturas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:users,id',
            'docente_id' => 'required|exists:docentes,id',
            'asignatura_id' => 'required|exists:asignaturas,id',
            'dia' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        $horario = Horario::findOrFail($id);
        $horario->update($request->all());

        $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
        return redirect()->route($route)->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy($id)
    {
        $horario = Horario::findOrFail($id);
        $horario->delete();
        
        $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
        return redirect()->route($route)->with('success', 'Horario eliminado correctamente.');
    }
}
