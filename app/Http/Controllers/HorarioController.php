<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Estudiante;
use App\Models\Docente;
use App\Models\Asignatura;
use Illuminate\Http\Request;

class HorarioController extends Controller
{

    public function index()
    {
        $horarios = Horario::with(['estudiante', 'docente', 'asignatura'])->get();
        return view('horarios.index', compact('horarios'));
    }

    public function create()
    {
        $estudiantes = Estudiante::all();
        $docentes = Docente::all();
        $asignaturas = Asignatura::all();
        return view('horarios.create', compact('estudiantes', 'docentes', 'asignaturas'));
    }


public function store(Request $request)
{
    $request->validate([
    'estudiante_id' => 'required|exists:estudiantes,id',
    'docente_id'    => 'required|exists:docentes,id',
    'asignatura_id' => 'required|exists:asignaturas,id',
    'dia'           => 'required|string|max:20',
    'hora_inicio'    => 'required|date_format:H:i',
    'hora_fin'       => 'required|date_format:H:i|after:hora_inicio',
    ]);

    Horario::create($request->only([
        'estudiante_id','docente_id','asignatura_id','dia','hora_inicio','hora_fin'
    ]));

    return redirect()->route('horarios.index')->with('success','Horario creado correctamente.');
}


    public function edit($id)
    {
        $horario = Horario::findOrFail($id);
        $estudiantes = Estudiante::all();
        $docentes = Docente::all();
        $asignaturas = Asignatura::all();
        return view('horarios.edit', compact('horario', 'estudiantes', 'docentes', 'asignaturas'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'estudiante_id' => 'required|exists:estudiantes,id',
        'docente_id'    => 'required|exists:docentes,id',
        'asignatura_id' => 'required|exists:asignaturas,id',
        'dia'           => 'required|string|max:20',
        'hora_inicio'   => 'required|date_format:H:i',
        'hora_fin'      => 'required|date_format:H:i|after:hora_inicio',
    ]);

    $horario = Horario::findOrFail($id);
    $horario->update($request->only([
        'estudiante_id','docente_id','asignatura_id','dia','hora_inicio','hora_fin'
    ]));

    return redirect()->route('horarios.index')->with('success','Horario actualizado correctamente.');
}

    public function destroy($id)
    {
        $horario = Horario::findOrFail($id);
        $horario->delete();
        return redirect()->route('horarios.index')->with('success', 'Horario eliminado correctamente.');
    }
}
