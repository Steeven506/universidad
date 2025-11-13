<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use App\Models\Docente;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    public function index()
    {
        $asignaturas = Asignatura::with('docentes')->get();
        return view('admin.asignaturas.index', compact('asignaturas'));
    }

    public function create()
    {
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        return view('admin.asignaturas.create', compact('docentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_asignatura' => 'required|string|max:100',
            'creditos' => 'required|integer|min:1',
            'docentes' => 'array',
            'docentes.*' => 'exists:docentes,id'
        ]);

        $asignatura = Asignatura::create([
            'nombre_asignatura' => $request->nombre_asignatura,
            'creditos' => $request->creditos,
        ]);

        // Asignar docentes si se seleccionaron
        if ($request->has('docentes')) {
            $asignatura->docentes()->attach($request->docentes);
        }

        return redirect()->route('admin.asignaturas.index')->with('success', 'Asignatura creada correctamente.');
    }

    public function edit(Asignatura $asignatura)
    {
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        return view('admin.asignaturas.edit', compact('asignatura', 'docentes'));
    }

    public function update(Request $request, Asignatura $asignatura)
    {
        $request->validate([
            'nombre_asignatura' => 'required|string|max:100',
            'creditos' => 'required|integer|min:1',
            'docentes' => 'array',
            'docentes.*' => 'exists:docentes,id'
        ]);

        $asignatura->update([
            'nombre_asignatura' => $request->nombre_asignatura,
            'creditos' => $request->creditos,
        ]);

        // Sincronizar docentes
        $asignatura->docentes()->sync($request->input('docentes', []));

        return redirect()->route('admin.asignaturas.index')->with('success', 'Asignatura actualizada correctamente.');
    }

    public function destroy(Asignatura $asignatura)
    {
        $asignatura->delete();
        return redirect()->route('admin.asignaturas.index')->with('success', 'Asignatura eliminada correctamente.');
    }

    /**
     * Mostrar formulario para asignar docentes a una asignatura
     */
    public function asignarDocentes(Asignatura $asignatura)
    {
        $docentes = Docente::orderBy('nombre')->orderBy('apellido')->get();
        $docentesAsignados = $asignatura->docentes->pluck('id')->toArray();
        
        return view('admin.asignaturas.asignar-docentes', compact('asignatura', 'docentes', 'docentesAsignados'));
    }

    /**
     * Guardar docentes asignados a una asignatura
     */
    public function guardarDocentes(Request $request, Asignatura $asignatura)
    {
        $request->validate([
            'docentes' => 'array',
            'docentes.*' => 'exists:docentes,id'
        ]);

        // Sincronizar docentes (elimina los no seleccionados y agrega los nuevos)
        $asignatura->docentes()->sync($request->input('docentes', []));

        return redirect()->route('admin.asignaturas.index')
            ->with('success', 'Docentes asignados correctamente a la asignatura.');
    }
}

