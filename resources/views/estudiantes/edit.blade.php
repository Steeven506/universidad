@extends('layouts.app')

@section('content')
<div class="py-4">
    <h1 class="h3 mb-4">✏️ Editar Estudiante</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estudiantes.update', $estudiante->id) }}" method="POST" class="card p-4 shadow-sm border-0">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $estudiante->nombre }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Apellido</label>
            <input type="text" name="apellido" class="form-control" value="{{ $estudiante->apellido }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Semestre</label>
            <input type="number" name="semestre" class="form-control" value="{{ $estudiante->semestre }}" required>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">⬅️ Volver</a>
            <button type="submit" class="btn btn-warning">💾 Actualizar</button>
        </div>
    </form>
</div>
@endsection
