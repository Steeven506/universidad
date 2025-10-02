@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">👨‍🎓 Lista de Estudiantes</h1>
    <a href="{{ route('estudiantes.create') }}" class="btn btn-primary">➕ Nuevo Estudiante</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($estudiantes->isEmpty())
    <div class="alert alert-warning">No hay estudiantes registrados.</div>
@else
    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Semestre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiantes as $e)
                <tr>
                    <td>{{ $e->id }}</td>
                    <td>{{ $e->nombre }}</td>
                    <td>{{ $e->apellido }}</td>
                    <td>{{ $e->semestre }}</td>
                    <td>
                    <a href="{{ route('estudiantes.edit', $e->id) }}" class="btn btn-warning btn-sm">✏️ Editar</a>

                    <form action="{{ route('estudiantes.destroy', $e->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este estudiante? 🗑️')">
                            Eliminar
                        </button>
                    </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
