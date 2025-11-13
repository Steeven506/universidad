@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <span><i class="fas fa-chalkboard-teacher"></i> Asignar Docentes a Asignatura</span>
                    </div>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Asignatura:</strong> {{ $asignatura->nombre_asignatura }} 
                        <span class="badge bg-primary">{{ $asignatura->creditos }} créditos</span>
                    </div>

                    <form action="{{ route('admin.asignaturas.guardar-docentes', $asignatura) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-users me-2"></i>Seleccionar Docentes que Pueden Dictar esta Asignatura
                            </label>
                            <p class="text-muted small">Selecciona todos los docentes capacitados para dictar esta asignatura</p>

                            @if($docentes->isEmpty())
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    No hay docentes registrados. Por favor, crea docentes primero.
                                </div>
                            @else
                                <div class="row">
                                    @foreach($docentes as $docente)
                                        <div class="col-md-6 mb-3">
                                            <div class="card h-100 {{ in_array($docente->id, $docentesAsignados) ? 'border-success' : '' }}">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input 
                                                            class="form-check-input" 
                                                            type="checkbox" 
                                                            name="docentes[]" 
                                                            value="{{ $docente->id }}" 
                                                            id="docente{{ $docente->id }}"
                                                            {{ in_array($docente->id, $docentesAsignados) ? 'checked' : '' }}
                                                        >
                                                        <label class="form-check-label w-100" for="docente{{ $docente->id }}">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <strong class="d-block">
                                                                        <i class="fas fa-user me-1"></i>
                                                                        {{ $docente->nombre }} {{ $docente->apellido }}
                                                                    </strong>
                                                                    <small class="text-muted">
                                                                        <i class="fas fa-graduation-cap me-1"></i>
                                                                        {{ $docente->especialidad }}
                                                                    </small>
                                                                    @if($docente->asignaturas->count() > 0)
                                                                        <div class="mt-1">
                                                                            <small class="text-info">
                                                                                <i class="fas fa-book me-1"></i>
                                                                                Dicta {{ $docente->asignaturas->count() }} asignatura(s)
                                                                            </small>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                @if(in_array($docente->id, $docentesAsignados))
                                                                    <span class="badge bg-success">
                                                                        <i class="fas fa-check"></i> Asignado
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.asignaturas.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary" {{ $docentes->isEmpty() ? 'disabled' : '' }}>
                                <i class="fas fa-save me-1"></i> Guardar Asignación
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Resumen de Asignación Actual -->
            @if(!$docentesAsignados->isEmpty())
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-list me-2"></i>Docentes Actualmente Asignados
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($asignatura->docentes as $docente)
                            <div class="col-md-6 mb-2">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <div>
                                        <strong>{{ $docente->nombre }} {{ $docente->apellido }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $docente->especialidad }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    .form-check-input:checked ~ .form-check-label {
        font-weight: 600;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .border-success {
        border-width: 2px !important;
    }
</style>
@endsection
