<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    /**
     * Display a listing of the groups.
     */
    public function index()
    {
        $groups = Group::with(['estudiantes'])->withCount('estudiantes')->orderBy('semestre')->orderBy('codigo')->get();
        return view('admin.groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new group.
     */
    public function create()
    {
        $estudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->get(['id', 'name', 'email']);

        return view('admin.groups.create', compact('estudiantes'));
    }

    /**
     * Store a newly created group in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo' => 'required|string|max:20|unique:groups,codigo',
            'semestre' => 'required|integer|min:1|max:12',
            'descripcion' => 'nullable|string|max:500',
            'activo' => 'boolean',
            'estudiantes' => 'nullable|array',
            'estudiantes.*' => 'exists:users,id'
        ]);

        try {
            DB::beginTransaction();
            
            $group = Group::create([
                'nombre' => $validated['nombre'],
                'codigo' => $validated['codigo'],
                'semestre' => $validated['semestre'],
                'descripcion' => $validated['descripcion'] ?? null,
                'activo' => $validated['activo'] ?? true,
            ]);

            // Asignar estudiantes al grupo si se proporcionaron
            if (!empty($validated['estudiantes'])) {
                $group->estudiantes()->attach($validated['estudiantes']);
            }

            DB::commit();
            
            return redirect()->route('admin.groups.index')
                ->with('success', 'Grupo creado correctamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Error al crear el grupo: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified group.
     */
    public function show(Group $group)
    {
        $group->load(['estudiantes', 'horarios.asignatura', 'horarios.docente']);
        return view('admin.groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified group.
     */
    public function edit(Group $group)
    {
        $estudiantes = User::whereHas('role', function($query) {
            $query->where('name', 'estudiante');
        })->get(['id', 'name', 'email']);

        $group->load('estudiantes');
        
        return view('admin.groups.edit', compact('group', 'estudiantes'));
    }

    /**
     * Update the specified group in storage.
     */
    public function update(Request $request, Group $group)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'codigo' => 'required|string|max:20|unique:groups,codigo,' . $group->id,
            'semestre' => 'required|integer|min:1|max:12',
            'descripcion' => 'nullable|string|max:500',
            'activo' => 'boolean',
            'estudiantes' => 'nullable|array',
            'estudiantes.*' => 'exists:users,id'
        ]);

        try {
            DB::beginTransaction();
            
            $group->update([
                'nombre' => $validated['nombre'],
                'codigo' => $validated['codigo'],
                'semestre' => $validated['semestre'],
                'descripcion' => $validated['descripcion'] ?? null,
                'activo' => $validated['activo'] ?? true,
            ]);

            // Sincronizar estudiantes
            $estudiantes = $validated['estudiantes'] ?? [];
            $group->estudiantes()->sync($estudiantes);

            DB::commit();
            
            return redirect()->route('admin.groups.index')
                ->with('success', 'Grupo actualizado correctamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Error al actualizar el grupo: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified group from storage.
     */
    public function destroy(Group $group)
    {
        try {
            // Verificar si el grupo tiene horarios asignados
            if ($group->horarios()->count() > 0) {
                return back()->with('error', 'No se puede eliminar el grupo porque tiene horarios asignados.');
            }

            DB::beginTransaction();
            
            // Desasociar estudiantes
            $group->estudiantes()->detach();
            
            // Eliminar el grupo
            $group->delete();
            
            DB::commit();
            
            return redirect()->route('admin.groups.index')
                ->with('success', 'Grupo eliminado correctamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar el grupo: ' . $e->getMessage());
        }
    }

    /**
     * Get groups for select2 (AJAX endpoint)
     */
    public function getGroups(Request $request)
    {
        $search = $request->input('q', '');
        
        $query = Group::active()->select('id', 'codigo', 'nombre', 'semestre');
        
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('codigo', 'like', "%{$search}%")
                  ->orWhere('nombre', 'like', "%{$search}%");
            });
        }
        
        $groups = $query->orderBy('semestre')
            ->orderBy('codigo')
            ->limit(50)
            ->get()
            ->map(function($group) {
                return [
                    'id' => $group->id,
                    'text' => $group->full_name . " (Semestre {$group->semestre})"
                ];
            });
            
        return response()->json($groups);
    }
}
