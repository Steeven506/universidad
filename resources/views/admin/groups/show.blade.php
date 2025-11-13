@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.groups.index') }}" class="btn btn-outline-light me-3 rounded-pill">
                        <i class="fas fa-arrow-left me-2"></i>Volver
                    </a>
                    <div>
                        <h1 class="text-white fw-bold mb-1">
                            <i class="fas fa-users me-2"></i>Detalles del Grupo
                        </h1>
                        <p class="text-white-50 mb-0">{{ $group->nombre }} • {{ $group->codigo }}</p>
                    </div>
                </div>
                <div class="d-flex align-items-center text-white">
                    <div class="me-3">
                        <a href="{{ route('admin.groups.edit', $group) }}" class="btn btn-outline-light rounded-pill me-2">
                            <i class="fas fa-edit me-1"></i>Editar
                        </a>
                        <div class="dropdown d-inline">
                            <button class="btn btn-outline-light rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-cog me-1"></i>Acciones
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i>Imprimir
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-2"></i>Eliminar Grupo
                                </a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="text-white-50">
                        <i class="far fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información del Grupo -->
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg h-100" style="border-radius: 20px;">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px 20px 0 0; border-bottom: none;">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2"></i>Información General
                    </h5>
                </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre del Grupo:</label>
                                <p class="text-muted mb-0">{{ $group->nombre }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Código:</label>
                                <p class="text-muted mb-0">
                                    <span class="badge bg-secondary">{{ $group->codigo }}</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Semestre:</label>
                                <p class="text-muted mb-0">
                                    <span class="badge bg-primary">{{ $group->semestre }}° Semestre</span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Estado:</label>
                                <p class="text-muted mb-0">
                                    <span class="badge {{ $group->activo ? 'bg-success' : 'bg-danger' }}">
                                        <i class="fas {{ $group->activo ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                        {{ $group->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </p>
                            </div>
                            @if($group->descripcion)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descripción:</label>
                                <p class="text-muted mb-0">{{ $group->descripcion }}</p>
                            </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label fw-bold">Creado:</label>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-calendar me-1"></i>{{ $group->created_at->format('d/m/Y') }}
                                    <i class="fas fa-clock me-1 ms-2"></i>{{ $group->created_at->format('H:i') }}
                                </p>
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-bold">Última actualización:</label>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-calendar me-1"></i>{{ $group->updated_at->format('d/m/Y') }}
                                    <i class="fas fa-clock me-1 ms-2"></i>{{ $group->updated_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Estudiantes del Grupo -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-lg h-100" style="border-radius: 20px;">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 20px 20px 0 0; border-bottom: none;">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-user-graduate me-2"></i>Estudiantes Inscritos 
                        <span class="badge bg-white text-dark rounded-pill">{{ $group->estudiantes->count() }}</span>
                    </h5>
                </div>
                        <div class="card-body">
                            @if($group->estudiantes->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                                <th>Inscripción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($group->estudiantes as $estudiante)
                                            <tr>
                                                <td><span class="badge bg-secondary">{{ $estudiante->id }}</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            {{ strtoupper(substr($estudiante->name, 0, 1)) }}
                                                        </div>
                                                        {{ $estudiante->name }}
                                                    </div>
                                                </td>
                                                <td>{{ $estudiante->email }}</td>
                                                <td class="small text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $estudiante->pivot->created_at->format('d/m/Y') }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fas fa-user-slash text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h6 class="text-muted">No hay estudiantes inscritos</h6>
                                    <p class="text-muted small">Este grupo aún no tiene estudiantes asignados.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

        <!-- Horarios del Grupo -->
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-lg" style="border-radius: 20px;">
                <div class="card-header text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 20px 20px 0 0; border-bottom: none; color: #8b4513 !important;">
                    <h5 class="mb-0 fw-bold" style="color: #8b4513 !important;">
                        <i class="fas fa-calendar-alt me-2"></i>Horarios de Clases 
                        <span class="badge bg-white rounded-pill" style="color: #8b4513;">{{ $group->horarios->count() }} {{ $group->horarios->count() == 1 ? 'clase' : 'clases' }}</span>
                    </h5>
                </div>
                        <div class="card-body">
                            @if($group->horarios->count() > 0)
                                <div class="row">
                                    @php
                                        $horariosAgrupados = $group->horarios->groupBy('dia');
                                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                                    @endphp
                                    @foreach($dias as $dia)
                                        @if($horariosAgrupados->has($dia))
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                                                <div class="card-header text-white py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px 15px 0 0; border-bottom: none;">
                                                    <h6 class="mb-0 fw-bold">
                                                        <i class="fas fa-calendar-day me-1"></i>{{ $dia }}
                                                    </h6>
                                                </div>
                                                <div class="card-body p-2">
                                                    @foreach($horariosAgrupados[$dia] as $horario)
                                                    <div class="border rounded p-2 mb-2 bg-light">
                                                        <div class="fw-bold text-primary mb-1">
                                                            <i class="fas fa-book me-1"></i>{{ $horario->asignatura->nombre_asignatura ?? 'Sin asignatura' }}
                                                        </div>
                                                        <div class="small text-muted mb-1">
                                                            <i class="fas fa-chalkboard-teacher me-1"></i>
                                                            {{ $horario->docente->nombre ?? 'Sin docente' }} {{ $horario->docente->apellido ?? '' }}
                                                        </div>
                                                        <div class="small">
                                                            <i class="fas fa-clock me-1"></i>
                                                            {{ date('g:i A', strtotime($horario->hora_inicio)) }} - {{ date('g:i A', strtotime($horario->hora_fin)) }}
                                                        </div>
                                                        @if($horario->asignatura && $horario->asignatura->creditos)
                                                        <div class="small">
                                                            <span class="badge bg-info">{{ $horario->asignatura->creditos }} créditos</span>
                                                        </div>
                                                        @endif
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Resumen de Asignaturas -->
                                <div class="mt-4">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-chart-pie me-2"></i>Resumen de Asignaturas
                                    </h6>
                                    <div class="row">
                                        @php
                                            $asignaturasUnicas = $group->horarios->unique('asignatura_id');
                                            $totalCreditos = $asignaturasUnicas->sum(function($horario) {
                                                return $horario->asignatura->creditos ?? 0;
                                            });
                                        @endphp
                                        @foreach($asignaturasUnicas as $horario)
                                        <div class="col-md-6 col-lg-4 mb-2">
                                            <div class="d-flex align-items-center p-2 bg-light rounded">
                                                <div class="me-3">
                                                    <i class="fas fa-book text-primary"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold small">{{ $horario->asignatura->nombre_asignatura ?? 'Sin nombre' }}</div>
                                                    <div class="text-muted small">
                                                        Docente: {{ $horario->docente->nombre ?? 'Sin asignar' }} {{ $horario->docente->apellido ?? '' }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="badge bg-primary">{{ $horario->asignatura->creditos ?? 0 }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-3 p-3 bg-primary bg-opacity-10 rounded">
                                        <div class="row text-center">
                                            <div class="col-md-4">
                                                <div class="fw-bold text-primary h5">{{ $asignaturasUnicas->count() }}</div>
                                                <div class="small text-muted">Asignaturas</div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="fw-bold text-primary h5">{{ $totalCreditos }}</div>
                                                <div class="small text-muted">Créditos Totales</div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="fw-bold text-primary h5">{{ $group->horarios->count() }}</div>
                                                <div class="small text-muted">Clases Semanales</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <i class="fas fa-calendar-times text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <h6 class="text-muted">No hay horarios programados</h6>
                                    <p class="text-muted small">Este grupo aún no tiene horarios de clases asignados.</p>
                                    <a href="{{ route('admin.horarios.create') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-plus me-1"></i>Agregar Horario
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación para Eliminar -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Eliminar Grupo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-warning me-2"></i>
                    <strong>¡Atención!</strong> Esta acción no se puede deshacer.
                </div>
                <p>¿Estás seguro de que deseas eliminar el grupo <strong>"{{ $group->nombre }}"</strong>?</p>
                <p class="text-muted small">
                    Esto eliminará:
                </p>
                <ul class="text-muted small">
                    <li>La información del grupo</li>
                    <li>Las asociaciones con estudiantes</li>
                    <li>Los horarios programados</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancelar
                </button>
                <form action="{{ route('admin.groups.destroy', $group) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Eliminar Grupo
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}

.badge {
    border-radius: 10px;
    font-weight: 500;
}

.modal-content {
    border-radius: 20px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    border-radius: 20px 20px 0 0;
    border-bottom: 1px solid #e9ecef;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    transition: all 0.3s ease;
}

.table th {
    border-bottom: 2px solid #e9ecef;
    font-weight: 600;
    color: #495057;
}

.table-responsive {
    border-radius: 15px;
}

@media print {
    .btn, .dropdown, .modal {
        display: none !important;
    }
    
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
    
    body {
        background: white !important;
    }
}

@media (max-width: 768px) {
    .d-flex.gap-2 {
        flex-direction: column;
        gap: 0.5rem !important;
    }
}
</style>
@endsection
