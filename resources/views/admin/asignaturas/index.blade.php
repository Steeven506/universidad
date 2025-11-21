@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-3 rounded-pill">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                    <div>
                        <h1 class="text-white fw-bold mb-1">
                            <i class="fas fa-book me-2"></i>Gestión de Asignaturas
                        </h1>
                        <p class="text-white-50 mb-0">Administra materias y créditos académicos</p>
                    </div>
                </div>
                <div class="d-flex align-items-center text-white">
                    <div class="me-3">
                        <a href="{{ route('admin.asignaturas.create') }}" class="btn btn-light rounded-pill">
                            <i class="fas fa-plus me-1"></i>Nueva Asignatura
                        </a>
                    </div>
                    <div class="text-white-50">
                        <i class="far fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px;">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="border-radius: 15px;">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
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
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="{{ route('admin.asignaturas.asignar-docentes', $asignatura) }}" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none;" data-bs-toggle="tooltip" title="Asignar Docentes">
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                </a>
                                                <a href="{{ route('admin.asignaturas.edit', $asignatura) }}" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none;" data-bs-toggle="tooltip" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.asignaturas.destroy', $asignatura) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #dc3545; border: none;" onclick="return confirm('¿Estás seguro de eliminar esta asignatura?')" data-bs-toggle="tooltip" title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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

            </div>
        </div>
    </div>
</div>

<style>
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    .table th {
        border-bottom: 2px solid #e9ecef;
        font-weight: 600;
        color: #495057;
    }
    
    .badge {
        border-radius: 10px;
        font-weight: 500;
    }
    
    .table-responsive {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .alert {
        border: none;
    }
    
    @media (max-width: 768px) {
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
    }
</style>

@endsection
