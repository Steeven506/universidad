@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <i class="fas fa-book-open"></i> Editar Asignatura
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.asignaturas.update', $asignatura) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre_asignatura" class="form-label">Nombre de la Asignatura *</label>
                            <input type="text" class="form-control @error('nombre_asignatura') is-invalid @enderror" 
                                   id="nombre_asignatura" name="nombre_asignatura" 
                                   value="{{ old('nombre_asignatura', $asignatura->nombre_asignatura) }}" required>
                            @error('nombre_asignatura')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="creditos" class="form-label">Créditos *</label>
                            <input type="number" class="form-control @error('creditos') is-invalid @enderror" 
                                   id="creditos" name="creditos" value="{{ old('creditos', $asignatura->creditos) }}" min="1" required>
                            @error('creditos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Docentes que Pueden Dictar esta Asignatura
                            </label>
                            <p class="text-muted small">Selecciona los docentes capacitados para dictar esta asignatura</p>
                            
                            @if(isset($docentes) && $docentes->count() > 0)
                                @php
                                    $docentesAsignados = $asignatura->docentes->pluck('id')->toArray();
                                @endphp
                                <div class="row">
                                    @foreach($docentes as $docente)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check">
                                                <input 
                                                    class="form-check-input" 
                                                    type="checkbox" 
                                                    name="docentes[]" 
                                                    value="{{ $docente->id }}" 
                                                    id="docente{{ $docente->id }}"
                                                    {{ in_array($docente->id, old('docentes', $docentesAsignados)) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="docente{{ $docente->id }}">
                                                    <strong>{{ $docente->nombre }} {{ $docente->apellido }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $docente->especialidad }}</small>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    No hay docentes registrados.
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Asignatura
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
