@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">➕ Nuevo Estudiante</h4>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('estudiantes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="Nombre" class="form-control" required value="{{ old('nombre') }}">
            </div>

            <div class="mb-3">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" name="apellido" id="Apellido" class="form-control" required value="{{ old('apellido') }}">
            </div>

            <div class="mb-3">
                <label for="semestre" class="form-label">Semestre</label>
                <input type="number" name="semestre" id="Semestre" class="form-control" required value="{{ old('semestre') }}">
            </div>

            <button type="submit" class="btn btn-success">💾 Guardar</button>
            <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary">⬅️ Volver</a>
        </form>
    </div>
</div>
@endsection

