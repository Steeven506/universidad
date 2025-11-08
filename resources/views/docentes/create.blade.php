@extends('layouts.app')

@section('content')
<div class="container">
    <h1>➕ Nuevo Docente</h1>

    <form action="{{ route('admin.docentes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre" required>
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido</label>
            <input type="text" class="form-control" name="apellido" id="apellido" required>
        </div>

        <div class="mb-3">
            <label for="especialidad" class="form-label">Especialidad</label>
            <input type="text" class="form-control" name="especialidad" id="especialidad" required>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('admin.docentes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection

