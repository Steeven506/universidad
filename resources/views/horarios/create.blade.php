@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        padding: 5px 10px;
        font-size: 0.875rem;
        line-height: 1.5;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
    }
</style>
@endpush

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

    <form action="{{ route('horarios.store') }}" method="POST" class="card p-4 shadow-sm border-0" id="horarioForm">
        @csrf

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">👨‍🎓 Estudiante</label>
                <select name="estudiante_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    @foreach($estudiantes as $e)
                        <option value="{{ $e->id }}" {{ old('estudiante_id') == $e->id ? 'selected' : '' }}>{{ $e->nombre }} {{ $e->apellido }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">👨‍🏫 Docente</label>
                <select name="docente_id" id="docente_id" class="form-select select2" required>
                    <option value="">Buscar docente...</option>
                    @if(old('docente_id'))
                        @php $docente = \App\Models\Docente::find(old('docente_id')); @endphp
                        @if($docente)
                            <option value="{{ $docente->id }}" selected>{{ $docente->full_name }}</option>
                        @endif
                    @endif
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">📘 Asignatura</label>
                <select name="asignatura_id" class="form-select" required>
                    <option value="">Seleccionar</option>
                    @foreach($asignaturas as $a)
                        <option value="{{ $a->id }}" {{ old('asignatura_id') == $a->id ? 'selected' : '' }}>{{ $a->nombre_asignatura }} ({{ $a->creditos }} créditos)</option>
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
