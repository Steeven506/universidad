@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        @if(auth()->user()->isSecretaria())
                            <a href="{{ route('secretaria.dashboard') }}" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        @endif
                        <span><i class="fas fa-calendar-alt"></i> Gestión de Horarios</span>
                    </div>
                    <div>
                        <button class="btn btn-light btn-sm me-2" id="toggleView">
                            <i class="fas fa-table"></i> <span id="viewText">Ver Tabla</span>
                        </button>
                        @if(auth()->user()->isSecretaria())
                            <a href="{{ route('secretaria.horarios.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> Asignar Horario
                            </a>
                        @else
                            <a href="{{ route('admin.horarios.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus"></i> Asignar Horario
                            </a>
                        @endif
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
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
                                                                <i class="fas fa-user-graduate"></i>
                                                                {{ $clase->estudiante->name ?? 'Sin estudiante' }}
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
                            <h6><i class="fas fa-info-circle"></i> Código de Color</h6>
                            <div class="d-flex gap-3">
                                <div>
                                    <span class="badge" style="background-color: #2196F3;">Ramos</span>
                                    <small class="text-muted ms-1">Clases programadas</small>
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
                                    <th>Estudiante</th>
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
                                            @if($horario->estudiante)
                                                {{ $horario->estudiante->name }}
                                            @else
                                                <span class="text-muted">Sin estudiante</span>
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
@endsection
