<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Group;
use App\Models\Docente;
use App\Models\Asignatura;
use App\Models\User;
use Illuminate\Http\Request;

class AdminHorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with(['group.estudiantes', 'docente', 'asignatura', 'estudiante'])->get();
        return view('admin.horarios.index', compact('horarios'));
    }

    public function create()
    {
        $groups = Group::active()->withCount('estudiantes')->orderBy('semestre')->orderBy('codigo')->get();
        
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        $asignaturas = Asignatura::with('docentes')->get(['id', 'nombre_asignatura', 'creditos']);
        
        return view('admin.horarios.create', compact('groups', 'docentes', 'asignaturas'));
    }

    public function store(Request $request)
    {
        try {
            // Validar los datos del formulario
            $validated = $request->validate(Horario::rules());
            
            // Crear el horario
            Horario::create($validated);
            
            // Determinar la ruta de redirección según el rol del usuario
            $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
            
            return redirect()->route($route)
                ->with('success', 'Horario asignado correctamente.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Capturar errores de validación y mostrarlos al usuario
            return back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Por favor, corrige los errores en el formulario.');
                
        } catch (\Exception $e) {
            // Capturar otros errores inesperados
            return back()
                ->withInput()
                ->with('error', 'Error al crear el horario: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $horario = Horario::with(['docente', 'asignatura', 'group.estudiantes', 'estudiante'])->findOrFail($id);
        $groups = Group::active()->withCount('estudiantes')->orderBy('semestre')->orderBy('codigo')->get();
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        $asignaturas = Asignatura::with('docentes')->get();
        
        // Obtener estudiantes para compatibilidad con la vista actual
        $estudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->orderBy('name')->get(['id', 'name', 'email']);
        
        return view('admin.horarios.edit', compact('horario', 'groups', 'docentes', 'asignaturas', 'estudiantes'));
    }

    public function update(Request $request, $id)
    {
        $horario = Horario::findOrFail($id);
        
        // Usar las validaciones completas del modelo
        $validated = $request->validate(Horario::rules());

        try {
            $horario->update($validated);
            
            $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
            return redirect()->route($route)->with('success', 'Horario actualizado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el horario: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $horario = Horario::findOrFail($id);
        $horario->delete();
        
        $route = auth()->user()->isSecretaria() ? 'secretaria.horarios.index' : 'admin.horarios.index';
        return redirect()->route($route)->with('success', 'Horario eliminado correctamente.');
    }
}
