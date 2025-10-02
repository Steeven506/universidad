@extends('layouts.app')

@section('content')
<div class="py-4">
    <h1 class="h3 mb-4">➕ Crear Horario</h1>

    {{-- Errores --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('horarios.store') }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">👨‍🎓 Estudiante</label>
                <select name="estudiante_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    @foreach($estudiantes as $e)
                        <option value="{{ $e->id }}">{{ $e->nombre }} {{ $e->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">👨‍🏫 Docente</label>
                <select name="docente_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    @foreach($docentes as $d)
                        <option value="{{ $d->id }}">{{ $d->nombre }} {{ $d->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">📘 Asignatura</label>
                <select name="asignatura_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    @foreach($asignaturas as $a)
                        <option value="{{ $a->id }}">{{ $a->nombre_asignatura }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">📅 Día</label>
                <input type="text" name="dia" class="form-control" placeholder="Ej: Lunes" required>
                  @error('dia')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">⏰ Hora Inicio</label>
                <input type="time" name="hora_inicio" class="form-control" required>
                @error('hora_inicio')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">⏰ Hora Fin</label>
                <input type="time" name="hora_fin" class="form-control" required>
                 @error('hora_fin')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('horarios.index') }}" class="btn btn-secondary">⬅️ Volver</a>
            <button type="submit" class="btn btn-success">💾 Guardar</button>
        </div>
    </form>
</div>
@endsection
