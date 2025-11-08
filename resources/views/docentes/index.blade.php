@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <span><i class="fas fa-chalkboard-teacher"></i> Lista de Docentes</span>
                    </div>
                    <a href="{{ route('admin.docentes.create') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Nuevo Docente
                    </a>
                </div>

                <div class="card-body">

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
                        <a href="{{ route('admin.docentes.edit', $d->id) }}" class="btn btn-sm btn-warning">✏️</a>

                        <form action="{{ route('admin.docentes.destroy', $d->id) }}" method="POST" class="d-inline">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

