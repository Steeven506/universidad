@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Lista de Horarios</h1>
    <a href="{{ route('horarios.create') }}" class="btn btn-primary">➕ Nuevo Horario</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($horarios->isEmpty())
    <div class="alert alert-warning">No hay horarios registrados.</div>
@else
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Estudiante</th>
                <th>Docente</th>
                <th>Asignatura</th>
                <th>Día</th>
                <th>Hora Inicio</th>
                <th>Hora Fin</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($horarios as $h)
                <tr>
                <td>{{ $h->estudiante->nombre ?? '' }} {{ $h->estudiante->apellido ?? '' }}</td>
                <td>{{ $h->docente->nombre ?? '' }} {{ $h->docente->apellido ?? '' }}</td>
                <td>{{ $h->asignatura->nombre_asignatura ?? '' }}</td>
                <td>{{ $h->dia }}</td>
                <td>{{ $h->hora_inicio }}</td>
                <td>{{ $h->hora_fin }}</td>

                    <td>
                        <a href="{{ route('horarios.edit', $h->id) }}" class="btn btn-sm btn-warning">✏️ Editar</a>
                        <form action="{{ route('horarios.destroy', $h->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
