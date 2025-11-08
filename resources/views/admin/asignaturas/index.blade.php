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
                        <span><i class="fas fa-book"></i> Gestión de Asignaturas</span>
                    </div>
                    <a href="{{ route('admin.asignaturas.create') }}" class="btn btn-dark btn-sm">
                        <i class="fas fa-plus"></i> Nueva Asignatura
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre de Asignatura</th>
                                    <th>Créditos</th>
                                    <th>Docentes</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($asignaturas as $asignatura)
                                    <tr>
                                        <td>{{ $asignatura->id }}</td>
                                        <td>{{ $asignatura->nombre_asignatura }}</td>
                                        <td><span class="badge bg-primary">{{ $asignatura->creditos }}</span></td>
                                        <td>
                                            @if($asignatura->docentes->count() > 0)
                                                @foreach($asignatura->docentes as $docente)
                                                    <span class="badge bg-success me-1">{{ $docente->nombre }} {{ $docente->apellido }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Sin docentes asignados</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.asignaturas.edit', $asignatura) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <form action="{{ route('admin.asignaturas.destroy', $asignatura) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta asignatura?')">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No hay asignaturas registradas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
