@extends('layouts.app')

@section('content')
<h1 class="h3 mb-4">Editar Horario</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('horarios.update', $horario->id) }}" method="POST" class="card p-4 shadow-sm">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Estudiante</label>
        <select name="estudiante_id" class="form-select" required>
            @foreach($estudiantes as $e)
                <option value="{{ $e->id }}" {{ $horario->estudiante_id == $e->id ? 'selected' : '' }}>
                    {{ $e->nombre }} {{ $e->apellido }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Docente</label>
        <select name="docente_id" class="form-select" required>
            @foreach($docentes as $d)
                <option value="{{ $d->id }}" {{ $horario->docente_id == $d->id ? 'selected' : '' }}>
                    {{ $d->nombre }} {{ $d->apellido }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Asignatura</label>
        <select name="asignatura_id" class="form-select" required>
            @foreach($asignaturas as $a)
                <option value="{{ $a->id }}" {{ $horario->asignatura_id == $a->id ? 'selected' : '' }}>
                    {{ $a->nombre_asignatura }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Día</label>
        <input type="text" name="dia" class="form-control" value="{{ $horario->dia }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Inicio</label>
        <input type="time" name="hora_inicio" class="form-control" value="{{ $horario->hora_inicio }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Hora Fin</label>
        <input type="time" name="hora_fin" class="form-control" value="{{ $horario->hora_fin }}">
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('horarios.index') }}" class="btn btn-secondary">⬅️ Volver</a>
        <button type="submit" class="btn btn-warning">💾 Actualizar</button>
    </div>
</form>
@endsection
