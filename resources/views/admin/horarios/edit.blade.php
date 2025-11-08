@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning">
                    <i class="fas fa-calendar-edit"></i> Editar Horario
                </div>

                <div class="card-body">
                    <form action="{{ auth()->user()->isSecretaria() ? route('secretaria.horarios.update', $horario) : route('admin.horarios.update', $horario) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="estudiante_id" class="form-label">Estudiante *</label>
                                <select class="form-select @error('estudiante_id') is-invalid @enderror" 
                                        id="estudiante_id" name="estudiante_id" required>
                                    <option value="">Seleccione un estudiante</option>
                                    @foreach($estudiantes as $estudiante)
                                        <option value="{{ $estudiante->id }}" 
                                            {{ old('estudiante_id', $horario->estudiante_id) == $estudiante->id ? 'selected' : '' }}>
                                            {{ $estudiante->name }} - {{ $estudiante->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('estudiante_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="docente_id" class="form-label">Docente *</label>
                                <select class="form-select @error('docente_id') is-invalid @enderror" 
                                        id="docente_id" name="docente_id" required>
                                    <option value="">Seleccione un docente</option>
                                    @foreach($docentes as $docente)
                                        <option value="{{ $docente->id }}" 
                                            {{ old('docente_id', $horario->docente_id) == $docente->id ? 'selected' : '' }}>
                                            {{ $docente->nombre }} {{ $docente->apellido }} - {{ $docente->especialidad }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('docente_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="asignatura_id" class="form-label">Asignatura *</label>
                                <select class="form-select @error('asignatura_id') is-invalid @enderror" 
                                        id="asignatura_id" name="asignatura_id" required>
                                    <option value="">Seleccione una asignatura</option>
                                    @foreach($asignaturas as $asignatura)
                                        <option value="{{ $asignatura->id }}" 
                                            {{ old('asignatura_id', $horario->asignatura_id) == $asignatura->id ? 'selected' : '' }}>
                                            {{ $asignatura->nombre_asignatura }} ({{ $asignatura->creditos }} créditos)
                                        </option>
                                    @endforeach
                                </select>
                                @error('asignatura_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="dia" class="form-label">Día *</label>
                                <select class="form-select @error('dia') is-invalid @enderror" 
                                        id="dia" name="dia" required>
                                    <option value="">Seleccione un día</option>
                                    <option value="Lunes" {{ old('dia', $horario->dia) == 'Lunes' ? 'selected' : '' }}>Lunes</option>
                                    <option value="Martes" {{ old('dia', $horario->dia) == 'Martes' ? 'selected' : '' }}>Martes</option>
                                    <option value="Miércoles" {{ old('dia', $horario->dia) == 'Miércoles' ? 'selected' : '' }}>Miércoles</option>
                                    <option value="Jueves" {{ old('dia', $horario->dia) == 'Jueves' ? 'selected' : '' }}>Jueves</option>
                                    <option value="Viernes" {{ old('dia', $horario->dia) == 'Viernes' ? 'selected' : '' }}>Viernes</option>
                                    <option value="Sábado" {{ old('dia', $horario->dia) == 'Sábado' ? 'selected' : '' }}>Sábado</option>
                                </select>
                                @error('dia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hora_inicio" class="form-label">Hora de Inicio *</label>
                                <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                       id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $horario->hora_inicio) }}" required>
                                @error('hora_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="hora_fin" class="form-label">Hora de Fin *</label>
                                <input type="time" class="form-control @error('hora_fin') is-invalid @enderror" 
                                       id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $horario->hora_fin) }}" required>
                                @error('hora_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ auth()->user()->isSecretaria() ? route('secretaria.horarios.index') : route('admin.horarios.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Horario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
