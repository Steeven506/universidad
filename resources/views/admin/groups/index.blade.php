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
                            <i class="fas fa-users me-2"></i>Gestión de Grupos
                        </h1>
                        <p class="text-white-50 mb-0">Administra grupos de estudiantes y clases</p>
                    </div>
                </div>
                <div class="d-flex align-items-center text-white">
                    <div class="me-3">
                        <a href="{{ route('admin.groups.create') }}" class="btn btn-light rounded-pill">
                            <i class="fas fa-plus me-1"></i>Nuevo Grupo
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

                    @if($groups->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No hay grupos creados aún. <a href="{{ route('admin.groups.create') }}">Crear el primer grupo</a>.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Semestre</th>
                                        <th>Estudiantes</th>
                                        <th>Estado</th>
                                        <th>Descripción</th>
                                        <th width="200px">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($groups as $group)
                                        <tr>
                                            <td>
                                                <strong class="text-primary">{{ $group->codigo }}</strong>
                                            </td>
                                            <td>{{ $group->nombre }}</td>
                                            <td>
                                                <span class="badge bg-info">{{ $group->semestre }}°</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-user-graduate me-1"></i>
                                                    {{ $group->estudiantes_count }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($group->activo)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check"></i> Activo
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times"></i> Inactivo
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($group->descripcion)
                                                    <span class="text-muted">{{ Str::limit($group->descripcion, 50) }}</span>
                                                @else
                                                    <span class="text-muted fst-italic">Sin descripción</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('admin.groups.show', $group) }}" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none;" data-bs-toggle="tooltip" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.groups.edit', $group) }}" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none;" data-bs-toggle="tooltip" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.groups.destroy', $group) }}" 
                                                          style="display: inline;" 
                                                          onsubmit="return confirm('¿Estás seguro de eliminar este grupo?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm rounded-pill shadow-sm" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #dc3545; border: none;" data-bs-toggle="tooltip" title="Eliminar">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p class="text-muted mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Total: {{ $groups->count() }} grupos
                                </p>
                            </div>
                        </div>
            @endif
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
