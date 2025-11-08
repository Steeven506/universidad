@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm me-2">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <span><i class="fas fa-book"></i> Lista de Asignaturas</span>
                    </div>
                    <a href="{{ route('admin.asignaturas.create') }}" class="btn btn-dark btn-sm">
                        <i class="fas fa-plus"></i> Nueva Asignatura
                    </a>
                </div>

                <div class="card-body">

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
                        <a href="{{ route('admin.asignaturas.edit', $a->id) }}" class="btn btn-sm btn-warning">✏️</a>
                        <form action="{{ route('admin.asignaturas.destroy', $a->id) }}" method="POST" class="d-inline">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

