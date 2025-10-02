@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">👨‍🏫 Lista de Docentes</h1>
    <a href="{{ route('docentes.create') }}" class="btn btn-primary">➕ Nuevo Docente</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($docentes->isEmpty())
    <div class="alert alert-warning">No hay docentes registrados.</div>
@else
    <table class="table table-striped table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Especialidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($docentes as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nombre }}</td>
                    <td>{{ $d->apellido }}</td>
                    <td>{{ $d->especialidad }}</td>
                    <td>
                        {{-- Pasar el objeto entero --}}
                        <a href="{{ route('docentes.edit', $d) }}" class="btn btn-sm btn-warning">✏️</a>

                        <form action="{{ route('docentes.destroy', $d) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection

