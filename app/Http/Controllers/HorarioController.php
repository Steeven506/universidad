<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Asignatura;
use App\Models\Docente;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HorarioController extends Controller
{
    /**
     * Muestra el horario del estudiante.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();
        
        // Obtener los grupos a los que pertenece el estudiante
        $gruposDelEstudiante = $user->groups()->pluck('groups.id');
        
        // Obtener horarios de los grupos del estudiante con relaciones cargadas
        $horarios = Horario::whereIn('group_id', $gruposDelEstudiante)
            ->with([
                'docente:id,nombre,apellido', 
                'asignatura:id,nombre_asignatura,creditos',
                'group.estudiantes:id,name,email'
            ])
            ->orderByRaw("FIELD(dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes')")
            ->orderBy('hora_inicio')
            ->get();

        return view('estudiante.horario', compact('horarios'));
    }

    /**
     * Store a newly created horario in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate(Horario::rules());

        try {
            $horario = Horario::create($validated);
            return redirect()->route('estudiante.horario')
                ->with('success', 'Horario agregado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al crear el horario: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified horario in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Horario  $horario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Horario $horario)
    {
        $validated = $request->validate(Horario::rules());

        try {
            $horario->update($validated);
            return redirect()->route('estudiante.horario')
                ->with('success', 'Horario actualizado correctamente.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar el horario: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el horario del docente.
     *
     * @return \Illuminate\View\View
     */
    public function horarioDocente()
    {
        $user = auth()->user();
        
        // Buscar el docente asociado al usuario por user_id
        $docente = Docente::where('user_id', $user->id)->first();
        
        // Si no hay asociación directa, buscar por nombre
        if (!$docente) {
            $nombreParts = explode(' ', $user->name);
            $docente = Docente::where('nombre', 'like', '%' . $nombreParts[0] . '%')
                ->orWhere('apellido', 'like', '%' . ($nombreParts[1] ?? '') . '%')
                ->first();
        }
        
        if (!$docente) {
            return view('docente.horario', [
                'horarios' => collect([]),
                'docente' => null,
                'message' => 'No se encontró un perfil de docente asociado a tu usuario. Por favor contacta al administrador para vincular tu cuenta.'
            ]);
        }
        
        // Obtener horarios del docente con relaciones cargadas
        $horarios = Horario::where('docente_id', $docente->id)
            ->with([
                'group.estudiantes:id,name,email', 
                'asignatura:id,nombre_asignatura,creditos',
                'estudiante:id,name,email'
            ])
            ->orderByRaw("FIELD(dia, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes')")
            ->orderBy('hora_inicio')
            ->get();

        return view('docente.horario', compact('horarios', 'docente'));
    }

    /**
     * Get docentes for select2
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDocentes(Request $request)
    {
        $search = $request->input('q', '');
        
        $query = Docente::select('id', 'nombre', 'apellido', 'especialidad');
        
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('especialidad', 'like', "%{$search}%");
            });
        }
        
        $docentes = $query->orderBy('nombre')
            ->orderBy('apellido')
            ->limit(50)
            ->get()
            ->map(function($docente) {
                return [
                    'id' => $docente->id,
                    'text' => $docente->nombre . ' ' . $docente->apellido . ' - ' . ($docente->especialidad ?? 'Sin especialidad')
                ];
            });
            
        return response()->json($docentes);
    }
}
