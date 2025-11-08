@extends('layouts.app')

@section('content')
<div class="container">
    <h1>✏️ Editar Docente</h1>

    <form action="{{ route('admin.docentes.update', $docente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" value="{{ $docente->Nombre }}" required>
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" name="apellido" id="apellido" value="{{ $docente->Apellido }}" required>
        </div>

        <div class="mb-3">
            <label for="especialidad" class="form-label">Especialidad</label>
            <input type="text" class="form-control" name="especialidad" id="especialidad" value="{{ $docente->Especialidad }}" required>
        </div>

        <button type="submit" class="btn btn-warning">Actualizar</button>
        <a href="{{ route('admin.docentes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
