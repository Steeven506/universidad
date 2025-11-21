@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    @if(auth()->user()->isSecretaria())
                        <a href="{{ route('secretaria.dashboard') }}" class="btn btn-outline-light me-3 rounded-pill">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-3 rounded-pill">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                    @endif
                    <div>
                        <h1 class="text-white fw-bold mb-1">
                            <i class="fas fa-calendar-alt me-2"></i>Gestión de Horarios
                        </h1>
                        <p class="text-white-50 mb-0">Administra horarios de clases y asignaturas</p>
                    </div>
                </div>
                <div class="d-flex align-items-center text-white">
                    <div class="me-3">
                        <button class="btn btn-outline-light rounded-pill me-2" id="toggleView">
                            <i class="fas fa-table me-1"></i><span id="viewText">Ver Tabla</span>
                        </button>
                        @if(auth()->user()->isSecretaria())
                            <a href="{{ route('secretaria.horarios.create') }}" class="btn btn-light rounded-pill">
                                <i class="fas fa-plus me-1"></i>Asignar Horario
                            </a>
                        @else
                            <a href="{{ route('admin.horarios.create') }}" class="btn btn-light rounded-pill">
                                <i class="fas fa-plus me-1"></i>Asignar Horario
                            </a>
                        @endif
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

                    <!-- Vista de Calendario -->
                    <div id="calendarView" class="mb-4" style="display: none;">
                        <h5 class="mb-3"><i class="fas fa-calendar-week"></i> Horario Semanal</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 100px;">HORA</th>
                                        <th class="text-center">Lunes</th>
                                        <th class="text-center">Martes</th>
                                        <th class="text-center">Miércoles</th>
                                        <th class="text-center">Jueves</th>
                                        <th class="text-center">Viernes</th>
                                        <th class="text-center">Sábado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Obtener rangos de horarios únicos
                                        $horasUnicas = $horarios->groupBy(function($item) {
                                            return $item->hora_inicio . '-' . $item->hora_fin;
                                        })->keys()->toArray();
                                        
                                        // Ordenar los rangos de horario
                                        usort($horasUnicas, function($a, $b) {
                                            return strtotime(explode('-', $a)[0]) - strtotime(explode('-', $b)[0]);
                                        });
                                        
                                        // Días de la semana en orden
                                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                                    @endphp

                                    @forelse($horasUnicas as $rangoHora)
                                        @php
                                            list($horaInicio, $horaFin) = explode('-', $rangoHora);
                                        @endphp
                                        <tr>
                                            <td class="fw-bold text-center align-middle" style="background-color: #f8f9fa;">
                                                {{ date('H:i', strtotime($horaInicio)) }}<br>
                                                <small class="text-muted">{{ date('H:i', strtotime($horaFin)) }}</small>
                                            </td>
                                            @foreach($dias as $dia)
                                                @php
                                                    $clases = $horarios->filter(function($item) use ($dia, $horaInicio) {
                                                        return $item->dia === $dia && 
                                                               $item->hora_inicio === $horaInicio;
                                                    });
                                                @endphp
                                                <td class="align-middle p-1" style="min-height: 80px;">
                                                    @foreach($clases as $clase)
                                                        <div class="p-2 mb-1 rounded" style="background-color: #e3f2fd; border-left: 3px solid #2196F3;">
                                                            <div class="fw-bold small">{{ $clase->asignatura->nombre_asignatura ?? 'Sin asignatura' }}</div>
                                                            <div class="small text-muted">
                                                                <i class="fas fa-chalkboard-teacher"></i>
                                                                {{ $clase->docente->nombre ?? '' }} {{ $clase->docente->apellido ?? '' }}
                                                            </div>
                                                            <div class="small text-muted">
                                                                <i class="fas fa-users"></i>
                                                                @if($clase->group)
                                                                    {{ $clase->group->full_name }} ({{ $clase->group->estudiantes->count() }} estudiantes)
                                                                @else
                                                                    <span class="text-warning">Sin grupo asignado</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    @if($clases->isEmpty())
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No hay horarios asignados</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Leyenda -->
                        <div class="mt-3">
                            <h6><i class="fas fa-info-circle"></i> Información de la Vista</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="small">Código de Color - Calendario</h6>
                                    <div class="d-flex gap-3">
                                        <div>
                                            <span class="badge" style="background-color: #2196F3;">
                                                <i class="fas fa-calendar"></i> Clases
                                            </span>
                                            <small class="text-muted ms-1">Horarios programados</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="small">Tipos de Asignación - Tabla</h6>
                                    <div class="d-flex flex-column gap-1">
                                        <div>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-users"></i> Grupo
                                            </span>
                                            <small class="text-muted ms-1">Clase grupal</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-info">
                                                <i class="fas fa-user"></i> Individual
                                            </span>
                                            <small class="text-muted ms-1">Clase individual</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-exclamation-triangle"></i> Sin asignación
                                            </span>
                                            <small class="text-muted ms-1">Requiere configuración</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vista de Tabla -->
                    <div id="tableView" class="table-responsive">
                        <table class="table table-striped table-hover table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Grupo / Estudiante</th>
                                    <th>Docente</th>
                                    <th>Asignatura</th>
                                    <th>Día</th>
                                    <th>Hora Inicio</th>
                                    <th>Hora Fin</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($horarios as $horario)
                                    <tr>
                                        <td>{{ $horario->id }}</td>
                                        <td>
                                            @if($horario->group)
                                                <div>
                                                    <span class="badge bg-primary mb-1">
                                                        <i class="fas fa-users me-1"></i>{{ $horario->group->full_name }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-graduation-cap me-1"></i>
                                                        {{ $horario->group->estudiantes->count() }} estudiante(s) - 
                                                        Semestre {{ $horario->group->semestre }}°
                                                    </small>
                                                    @if($horario->group->estudiantes->count() > 0)
                                                        <br>
                                                        <small class="text-info">
                                                            <i class="fas fa-info-circle me-1"></i>
                                                            Ver estudiantes: 
                                                            @foreach($horario->group->estudiantes->take(3) as $est)
                                                                {{ $est->name }}@if(!$loop->last), @endif
                                                            @endforeach
                                                            @if($horario->group->estudiantes->count() > 3)
                                                                <span class="text-muted">... y {{ $horario->group->estudiantes->count() - 3 }} más</span>
                                                            @endif
                                                        </small>
                                                    @endif
                                                </div>
                                            @elseif($horario->estudiante)
                                                <div>
                                                    <span class="badge bg-info mb-1">
                                                        <i class="fas fa-user me-1"></i>Individual
                                                    </span>
                                                    <br>
                                                    <strong>{{ $horario->estudiante->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">Asignación individual</small>
                                                </div>
                                            @else
                                                <div class="text-center">
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-exclamation-triangle me-1"></i>Sin asignación
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">Revisa la configuración</small>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($horario->docente)
                                                {{ $horario->docente->nombre }} {{ $horario->docente->apellido }}
                                            @else
                                                <span class="text-muted">Sin docente</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($horario->asignatura)
                                                {{ $horario->asignatura->nombre_asignatura }}
                                            @else
                                                <span class="text-muted">Sin asignatura</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-primary">{{ $horario->dia }}</span></td>
                                        <td>{{ $horario->hora_inicio }}</td>
                                        <td>{{ $horario->hora_fin }}</td>
                                        <td class="text-center">
                                            @if(auth()->user()->isSecretaria())
                                                <a href="{{ route('secretaria.horarios.edit', $horario) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('secretaria.horarios.destroy', $horario) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este horario?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('admin.horarios.edit', $horario) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.horarios.destroy', $horario) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este horario?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No hay horarios asignados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    </div>

                    <div class="mt-3">
                        @if(auth()->user()->isSecretaria())
                            <a href="{{ route('secretaria.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Dashboard
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al Dashboard
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggleView');
        const calendarView = document.getElementById('calendarView');
        const tableView = document.getElementById('tableView');
        const viewText = document.getElementById('viewText');
        
        let showingCalendar = false;
        
        toggleBtn.addEventListener('click', function() {
            showingCalendar = !showingCalendar;
            
            if (showingCalendar) {
                calendarView.style.display = 'block';
                tableView.style.display = 'none';
                viewText.textContent = 'Ver Tabla';
                toggleBtn.querySelector('i').className = 'fas fa-table';
            } else {
                calendarView.style.display = 'none';
                tableView.style.display = 'block';
                viewText.textContent = 'Ver Calendario';
                toggleBtn.querySelector('i').className = 'fas fa-calendar-alt';
            }
        });
    });
</script>
@endpush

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
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important;
        transition: all 0.3s ease;
    }
    
    .table-responsive {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .alert {
        border: none;
    }
    
    @media (max-width: 768px) {
        .btn-group {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .table-responsive {
            font-size: 0.875rem;
        }
    }
</style>

@endsection
