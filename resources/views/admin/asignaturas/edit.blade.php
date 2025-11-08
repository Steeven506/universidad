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
