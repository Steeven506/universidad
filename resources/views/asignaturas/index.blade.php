@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">📘 Lista de Asignaturas</h1>
    <a href="{{ route('asignaturas.create') }}" class="btn btn-primary">➕ Nueva Asignatura</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($asignaturas->isEmpty())
    <div class="alert alert-warning">No hay asignaturas registradas.</div>
@else
    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Créditos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asignaturas as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->nombre_asignatura }}</td>
                    <td>{{ $a->creditos }}</td>
                    <td>
                        <a href="{{ route('asignaturas.edit', $a->id) }}" class="btn btn-sm btn-warning">✏️</a>
                        <form action="{{ route('asignaturas.destroy', $a->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta asignatura?')">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection

