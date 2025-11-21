@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="text-white fw-bold mb-1">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Mi Horario de Enseñanza
                    </h1>
                    @if(isset($docente) && $docente)
                        <p class="text-white-50 mb-0">
                            {{ $docente->nombre }} {{ $docente->apellido }}
                            @if($docente->especialidad)
                                • {{ $docente->especialidad }}
                            @endif
                        </p>
                                <button type="button" class="btn btn-outline-light btn-sm" id="themeToggle">
                                    <i class="fas fa-moon me-1"></i>Modo Oscuro
                                </button>
                                <button class="btn btn-outline-light btn-sm" id="imprimirHorario">
                                    <i class="fas fa-print me-1"></i>Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Barra de controles dinámicos -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-0" id="searchSchedule" 
                                       placeholder="Buscar asignatura, estudiante o día...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="filterSubject">
                                <option value="">Todas las asignaturas</option>
                                @foreach($horarios->unique('asignatura_id') as $horario)
                                    <option value="{{ $horario->asignatura->nombre_asignatura }}">{{ $horario->asignatura->nombre_asignatura }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="filterDay">
                                <option value="">Todos los días</option>
                                <option value="Lunes">Lunes</option>
                                <option value="Martes">Martes</option>
                                <option value="Miércoles">Miércoles</option>
                                <option value="Jueves">Jueves</option>
                                <option value="Viernes">Viernes</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(isset($message))
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ $message }}
                        </div>
                    @elseif($horarios->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No tienes horarios asignados actualmente.
                        </div>
                    @else
                        <!-- Panel de información dinámica -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-success h-100">
                                    <div class="card-body text-center">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div class="clock-container me-3">
                                                <i class="fas fa-clock text-success fa-2x" id="currentTimeIcon"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0" id="currentTime">--:--</h5>
                                                <small class="text-muted" id="currentDate">--</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-success" id="currentStatus">Verificando...</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info h-100" id="nextClassCard">
                                    <div class="card-body">
                                        <h6 class="card-title text-info">
                                            <i class="fas fa-arrow-right me-2"></i>Próxima Clase
                                        </h6>
                                        <div id="nextClassInfo">
                                            <div class="placeholder-glow">
                                                <span class="placeholder col-8"></span>
                                                <span class="placeholder col-6"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-warning">
                                            <i class="fas fa-calendar-day me-2"></i>Clases Hoy
                                        </h6>
                                        <div id="todayClassesInfo">
                                            <span class="badge bg-warning text-dark" id="todayCount">0</span>
                                            <small class="text-muted ms-2">clases programadas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-primary h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-primary">
                                            <i class="fas fa-users me-2"></i>Mis Estudiantes
                                        </h6>
                                        <div id="totalStudentsInfo">
                                            @php
                                                $totalStudents = $horarios->filter(function($h) { return $h->group; })
                                                    ->pluck('group')->unique('id')
                                                    ->sum(function($group) { return $group->estudiantes->count(); });
                                            @endphp
                                            <span class="badge bg-primary" id="studentCount">{{ $totalStudents }}</span>
                                            <small class="text-muted ms-2">estudiantes total</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vista de Tabla -->
                        <div class="table-responsive" id="horarioTable" style="display: block;">
                            <table class="table table-bordered table-hover">
                                <thead class="table-success">
                                    <tr>
                                        <th>Hora</th>
                                        <th class="text-center">Lunes</th>
                                        <th class="text-center">Martes</th>
                                        <th class="text-center">Miércoles</th>
                                        <th class="text-center">Jueves</th>
                                        <th class="text-center">Viernes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Obtener rangos de horarios únicos
                                        $horasUnicas = $horarios->groupBy(function($item) {
                                            // Normalizar formato de horas para consistencia
                                            $inicio = date('H:i', strtotime($item->hora_inicio));
                                            $fin = date('H:i', strtotime($item->hora_fin));
                                            return $inicio . '-' . $fin;
                                        })->keys()->toArray();
                                        
                                        // Ordenar los rangos de horario
                                        usort($horasUnicas, function($a, $b) {
                                            return strtotime(explode('-', $a)[0]) - strtotime(explode('-', $b)[0]);
                                        });
                                        
                                        // Días de la semana en orden
                                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
                                    @endphp

                                    @foreach($horasUnicas as $rangoHora)
                                        @php
                                            list($horaInicio, $horaFin) = explode('-', $rangoHora);
                                            $horaFormato = date('g:i A', strtotime($horaInicio)) . ' - ' . date('g:i A', strtotime($horaFin));
                                        @endphp
                                        <tr>
                                            <td class="font-weight-bold">{{ $horaFormato }}</td>
                                            @foreach($dias as $dia)
                                                @php
                                                    $clase = $horarios->first(function($item) use ($dia, $horaInicio) {
                                                        // Normalizar formatos de hora para comparación
                                                        $itemHoraInicio = date('H:i', strtotime($item->hora_inicio));
                                                        $rangoHoraInicio = date('H:i', strtotime($horaInicio));
                                                        
                                                        return $item->dia === $dia && $itemHoraInicio === $rangoHoraInicio;
                                                    });
                                                @endphp
                                                <td class="align-middle class-cell" 
                                                    data-day="{{ $dia }}" 
                                                    data-time="{{ $horaInicio }}"
                                                    data-subject="{{ $clase ? $clase->asignatura->nombre_asignatura : '' }}"
                                                    data-group="{{ $clase && $clase->group ? $clase->group->full_name : '' }}">
                                                    @if($clase)
                                                        <div class="class-card-teacher p-3 rounded position-relative overflow-hidden" 
                                                             data-bs-toggle="tooltip" 
                                                             data-bs-placement="top"
                                                             data-bs-html="true"
                                                             data-bs-title="
                                                                <strong>{{ $clase->asignatura->nombre_asignatura }}</strong><br>
                                                                @if($clase->group)
                                                                    <i class='fas fa-users me-1'></i>{{ $clase->group->full_name }} ({{ $clase->group->estudiantes->count() }} estudiantes)<br>
                                                                @endif
                                                                <i class='fas fa-clock me-1'></i>{{ date('g:i A', strtotime($clase->hora_inicio)) }} - {{ date('g:i A', strtotime($clase->hora_fin)) }}<br>
                                                                <i class='fas fa-star me-1'></i>{{ $clase->asignatura->creditos ?? 0 }} créditos
                                                             ">
                                                            <div class="class-subject fw-bold text-success">
                                                                <i class="fas fa-book me-1"></i>
                                                                {{ $clase->asignatura->nombre_asignatura ?? 'Sin asignatura' }}
                                                            </div>
                                                            @if($clase->group)
                                                                <div class="class-group small text-primary">
                                                                    <i class="fas fa-users me-1"></i>
                                                                    {{ $clase->group->full_name }}
                                                                </div>
                                                                <div class="class-students small text-muted">
                                                                    <i class="fas fa-user-graduate me-1"></i>
                                                                    {{ $clase->group->estudiantes->count() }} estudiantes - Semestre {{ $clase->group->semestre }}°
                                                                </div>
                                                            @elseif($clase->estudiante)
                                                                <div class="class-individual small text-info">
                                                                    <i class="fas fa-user me-1"></i>
                                                                    {{ $clase->estudiante->name }} (Individual)
                                                                </div>
                                                            @else
                                                                <div class="class-no-assign small text-warning">
                                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                                    Sin asignación
                                                                </div>
                                                            @endif
                                                            <div class="class-time small text-success">
                                                                <i class="far fa-clock me-1"></i>
                                                                {{ date('g:i A', strtotime($clase->hora_inicio)) }} - {{ date('g:i A', strtotime($clase->hora_fin)) }}
                                                            </div>
                                                            @if($clase->asignatura->creditos)
                                                                <div class="class-credits position-absolute top-0 end-0 me-2 mt-1">
                                                                    <span class="badge bg-success">{{ $clase->asignatura->creditos }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <div class="empty-slot text-center text-muted py-4">
                                                            <i class="fas fa-plus-circle opacity-25"></i>
                                                            <div class="small mt-1">Libre</div>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
                    </div>

                        <!-- Vista de Calendario -->
                        <div id="horarioCalendar" style="display: none;">
                            <div class="calendar-view">
                                <div class="row">
                                    @php
                                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'];
                                    @endphp
                                    @foreach($dias as $dia)
                                        <div class="col-md-2 col-sm-6 mb-4">
                                            <div class="day-column">
                                                <div class="day-header bg-success text-white text-center py-2 rounded-top">
                                                    <h6 class="mb-0">{{ $dia }}</h6>
                                                    <small>{{ now()->startOfWeek()->addDays($loop->index)->format('d/m') }}</small>
                                                </div>
                                                <div class="day-content border border-top-0 rounded-bottom min-vh-50">
                                                    @php
                                                        $clasesDelDia = $horarios->where('dia', $dia)->sortBy('hora_inicio');
                                                    @endphp
                                                    @forelse($clasesDelDia as $clase)
                                                        <div class="calendar-event-teacher p-2 m-2 rounded shadow-sm bg-light border-start border-4 border-success"
                                                             data-bs-toggle="tooltip"
                                                             data-bs-title="{{ $clase->asignatura->nombre_asignatura }} - {{ $clase->group ? $clase->group->full_name : 'Individual' }}">
                                                            <div class="fw-bold small text-success">
                                                                {{ Str::limit($clase->asignatura->nombre_asignatura, 18) }}
                                                            </div>
                                                            <div class="text-muted small">
                                                                <i class="fas fa-clock me-1"></i>
                                                                {{ date('g:i A', strtotime($clase->hora_inicio)) }}
                                                            </div>
                                                            @if($clase->group)
                                                                <div class="text-primary small">
                                                                    <i class="fas fa-users me-1"></i>
                                                                    {{ $clase->group->codigo }}
                                                                </div>
                                                                <div class="text-muted small">
                                                                    {{ $clase->group->estudiantes->count() }} estudiantes
                                                                </div>
                                                            @else
                                                                <div class="text-info small">
                                                                    <i class="fas fa-user me-1"></i>Individual
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @empty
                                                        <div class="text-center text-muted py-4">
                                                            <i class="fas fa-calendar-times fa-2x mb-2 opacity-25"></i>
                                                            <div class="small">Sin clases</div>
                                                        </div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Vista de Estudiantes -->
                        <div id="estudiantesView" style="display: none;">
                            <div class="row">
                                @php
                                    $gruposConEstudiantes = $horarios->filter(function($h) { return $h->group; })
                                        ->pluck('group')->unique('id');
                                @endphp
                                @foreach($gruposConEstudiantes as $grupo)
                                    <div class="col-md-6 mb-4">
                                        <div class="card border-success">
                                            <div class="card-header bg-success text-white">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-users me-2"></i>{{ $grupo->full_name }}
                                                    <span class="badge bg-light text-dark float-end">{{ $grupo->estudiantes->count() }} estudiantes</span>
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <small class="text-muted">
                                                        <i class="fas fa-graduation-cap me-1"></i>Semestre {{ $grupo->semestre }}°
                                                        @if($grupo->descripcion)
                                                            | {{ $grupo->descripcion }}
                                                        @endif
                                                    </small>
                                                </div>
                                                
                                                <!-- Asignaturas que dicto a este grupo -->
                                                @php
                                                    $asignaturasGrupo = $horarios->where('group_id', $grupo->id)->unique('asignatura_id');
                                                @endphp
                                                <div class="mb-3">
                                                    <strong class="text-success">Asignaturas que dicto:</strong>
                                                    @foreach($asignaturasGrupo as $horarioAsig)
                                                        <span class="badge bg-success me-1">{{ $horarioAsig->asignatura->nombre_asignatura }}</span>
                                                    @endforeach
                                                </div>

                                                <!-- Lista de estudiantes -->
                                                <div class="students-list" style="max-height: 200px; overflow-y: auto;">
                                                    @foreach($grupo->estudiantes->take(10) as $estudiante)
                                                        <div class="d-flex align-items-center mb-2 p-2 bg-light rounded">
                                                            <i class="fas fa-user-graduate text-success me-2"></i>
                                                            <div>
                                                                <div class="fw-bold small">{{ $estudiante->name }}</div>
                                                                <small class="text-muted">{{ $estudiante->email }}</small>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                    
                                                    @if($grupo->estudiantes->count() > 10)
                                                        <div class="text-center text-muted">
                                                            <small>... y {{ $grupo->estudiantes->count() - 10 }} estudiantes más</small>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                
                                @if($gruposConEstudiantes->isEmpty())
                                    <div class="col-12">
                                        <div class="alert alert-info text-center">
                                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                                            <h5>No hay grupos asignados</h5>
                                            <p class="mb-0">Actualmente no tienes grupos de estudiantes asignados.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                    @endif

                    <!-- Resumen de Asignaturas -->
                    @if(!$horarios->isEmpty())
                    <div class="mt-4">
                        <h5><i class="fas fa-book me-2"></i>Resumen de Asignaturas que Imparto</h5>
                        <div class="row">
                            @php
                                $asignaturasUnicas = $horarios->unique('asignatura_id')->map(function($item) use ($horarios) {
                                    $estudiantes = $horarios->where('asignatura_id', $item->asignatura_id)
                                        ->pluck('estudiante.name')
                                        ->unique()
                                        ->filter();
                                    
                                    $horas = $horarios->where('asignatura_id', $item->asignatura_id)
                                        ->groupBy('dia')
                                        ->map(function($clases) {
                                            return $clases->first()->hora_inicio . ' - ' . $clases->first()->hora_fin;
                                        });
                                    
                                    return [
                                        'nombre' => $item->asignatura->nombre_asignatura ?? 'Sin nombre',
                                        'estudiantes' => $estudiantes,
                                        'dias_horas' => $horas,
                                        'creditos' => $item->asignatura->creditos ?? 0
                                    ];
                                });
                            @endphp

                            @foreach($asignaturasUnicas as $asignatura)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-success">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold text-success">
                                                <i class="fas fa-book-open me-2"></i>{{ $asignatura['nombre'] }}
                                                <span class="badge bg-success float-end">{{ $asignatura['creditos'] }} créditos</span>
                                            </h6>
                                            <div class="schedule-info mb-3">
                                                <strong><i class="far fa-calendar-alt me-2"></i>Horario:</strong>
                                                <ul class="list-unstyled mt-2">
                                                    @foreach($asignatura['dias_horas'] as $dia => $hora)
                                                        <li>
                                                            <i class="far fa-clock me-2"></i>
                                                            <span class="fw-bold">{{ $dia }}:</span> 
                                                            {{ date('g:i A', strtotime(explode(' - ', $hora)[0])) }} - {{ date('g:i A', strtotime(explode(' - ', $hora)[1])) }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                            <div>
                                                <strong><i class="fas fa-users me-2"></i>Estudiantes ({{ $asignatura['estudiantes']->count() }}):</strong>
                                                <ul class="list-unstyled mt-2">
                                                    @foreach($asignatura['estudiantes'] as $estudiante)
                                                        <li class="small">
                                                            <i class="fas fa-user-graduate me-2"></i>{{ $estudiante }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Resumen de Carga Académica -->
                        @php
                            $totalClases = $horarios->count();
                            $totalAsignaturas = $asignaturasUnicas->count();
                        @endphp
                        <div class="alert alert-success mt-3 mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Total de clases:</strong> {{ $totalClases }} | 
                                    <strong>Asignaturas:</strong> {{ $totalAsignaturas }}
                                </div>
                                <div>
                                    <span class="badge bg-success">
                                        <i class="fas fa-chalkboard-teacher me-1"></i>Docente Activo
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Variables globales específicas para docente
    let currentView = 'table';
    let isDarkMode = false;
    let scheduleData = @json($horarios);
    
    document.addEventListener('DOMContentLoaded', function() {
        initializeTeacherScheduleApp();
    });
    
    function initializeTeacherScheduleApp() {
        initializeClock();
        initializeTooltips();
        setupTeacherEventListeners();
        updateTodayClasses();
        updateNextClass();
        setInterval(updateClock, 1000);
        setInterval(updateNextClass, 30000);
    }
    
    // Funciones de reloj (similares a estudiante)
    function initializeClock() {
        updateClock();
    }
    
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('es-ES', { 
            hour: '2-digit', 
            minute: '2-digit',
            hour12: true 
        });
        const dateString = now.toLocaleDateString('es-ES', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        
        document.getElementById('currentTime').textContent = timeString;
        document.getElementById('currentDate').textContent = dateString;
        updateCurrentStatus();
    }
    
    function updateCurrentStatus() {
        const now = new Date();
        const currentDay = now.toLocaleDateString('es-ES', { weekday: 'long' });
        const currentTime = now.toTimeString().substring(0, 5);
        
        const dayMap = {
            'lunes': 'Lunes', 'martes': 'Martes', 'miércoles': 'Miércoles',
            'jueves': 'Jueves', 'viernes': 'Viernes'
        };
        
        const mappedDay = dayMap[currentDay.toLowerCase()];
        
        const currentClass = scheduleData.find(clase => {
            if (clase.dia !== mappedDay) return false;
            const startTime = clase.hora_inicio.substring(0, 5);
            const endTime = clase.hora_fin.substring(0, 5);
            return currentTime >= startTime && currentTime <= endTime;
        });
        
        const statusElement = document.getElementById('currentStatus');
        
        if (currentClass) {
            statusElement.textContent = 'Enseñando';
            statusElement.className = 'badge bg-success pulse';
        } else if (['lunes', 'martes', 'miércoles', 'jueves', 'viernes'].includes(currentDay.toLowerCase())) {
            statusElement.textContent = 'Día académico';
            statusElement.className = 'badge bg-warning text-dark';
        } else {
            statusElement.textContent = 'Descanso';
            statusElement.className = 'badge bg-info';
        }
    }
    
    function updateNextClass() {
        const now = new Date();
        const currentDay = now.toLocaleDateString('es-ES', { weekday: 'long' });
        const currentTime = now.toTimeString().substring(0, 5);
        
        const dayMap = {
            'lunes': 'Lunes', 'martes': 'Martes', 'miércoles': 'Miércoles',
            'jueves': 'Jueves', 'viernes': 'Viernes'
        };
        
        let nextClass = null;
        let minTimeDiff = Infinity;
        
        scheduleData.forEach(clase => {
            const classDayIndex = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'].indexOf(clase.dia);
            const currentDayIndex = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'].indexOf(dayMap[currentDay.toLowerCase()]);
            
            if (classDayIndex !== -1) {
                let dayDiff = classDayIndex - currentDayIndex;
                if (dayDiff < 0) dayDiff += 7;
                
                const classTime = clase.hora_inicio.substring(0, 5);
                const timeDiff = dayDiff * 24 * 60 + 
                    parseInt(classTime.split(':')[0]) * 60 + 
                    parseInt(classTime.split(':')[1]) -
                    (parseInt(currentTime.split(':')[0]) * 60 + parseInt(currentTime.split(':')[1]));
                
                if (timeDiff > 0 && timeDiff < minTimeDiff) {
                    minTimeDiff = timeDiff;
                    nextClass = clase;
                }
            }
        });
        
        const nextClassElement = document.getElementById('nextClassInfo');
        if (nextClass) {
            const groupInfo = nextClass.group ? 
                `${nextClass.group.codigo} (${nextClass.group.estudiantes.length} estudiantes)` : 
                'Clase individual';
                
            nextClassElement.innerHTML = `
                <div class="fw-bold text-info">${nextClass.asignatura.nombre_asignatura}</div>
                <div class="small text-muted">
                    <i class="fas fa-calendar me-1"></i>${nextClass.dia}
                </div>
                <div class="small text-muted">
                    <i class="fas fa-clock me-1"></i>${convertTo12Hour(nextClass.hora_inicio)} - ${convertTo12Hour(nextClass.hora_fin)}
                </div>
                <div class="small text-success">
                    <i class="fas fa-users me-1"></i>${groupInfo}
                </div>
            `;
        } else {
            nextClassElement.innerHTML = `
                <div class="text-muted text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <div>No hay más clases programadas</div>
                </div>
            `;
        }
    }
    
    function convertTo12Hour(time24) {
        const [hours, minutes] = time24.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 || 12;
        return `${hour12}:${minutes} ${ampm}`;
    }
    
    function updateTodayClasses() {
        const today = new Date().toLocaleDateString('es-ES', { weekday: 'long' });
        const dayMap = {
            'lunes': 'Lunes', 'martes': 'Martes', 'miércoles': 'Miércoles',
            'jueves': 'Jueves', 'viernes': 'Viernes'
        };
        
        const mappedToday = dayMap[today.toLowerCase()];
        const todayClasses = scheduleData.filter(clase => clase.dia === mappedToday);
        
        document.getElementById('todayCount').textContent = todayClasses.length;
    }
    
    function initializeTooltips() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    function setupTeacherEventListeners() {
        // Cambio de vista - 3 vistas para docente
        document.getElementById('toggleView').addEventListener('click', function() {
            switchTeacherView('table');
        });
        
        document.getElementById('toggleCalendar').addEventListener('click', function() {
            switchTeacherView('calendar');
        });
        
        document.getElementById('toggleStudents').addEventListener('click', function() {
            switchTeacherView('students');
        });
        
        // Modo oscuro
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
        
        // Búsqueda
        document.getElementById('searchSchedule').addEventListener('input', handleTeacherSearch);
        
        // Filtros
        document.getElementById('filterSubject').addEventListener('change', handleSubjectFilter);
        document.getElementById('filterDay').addEventListener('change', handleDayFilter);
        
        // Imprimir
        document.getElementById('imprimirHorario').addEventListener('click', handleTeacherPrint);
    }
    
    function switchTeacherView(view) {
        currentView = view;
        
        const tableView = document.getElementById('horarioTable');
        const calendarView = document.getElementById('horarioCalendar');
        const studentsView = document.getElementById('estudiantesView');
        
        const toggleBtn = document.getElementById('toggleView');
        const calendarBtn = document.getElementById('toggleCalendar');
        const studentsBtn = document.getElementById('toggleStudents');
        
        // Ocultar todas las vistas
        tableView.style.display = 'none';
        calendarView.style.display = 'none';
        studentsView.style.display = 'none';
        
        // Remover clases activas
        toggleBtn.classList.remove('active');
        calendarBtn.classList.remove('active');
        studentsBtn.classList.remove('active');
        
        // Mostrar vista seleccionada
        switch(view) {
            case 'table':
                tableView.style.display = 'block';
                toggleBtn.classList.add('active');
                break;
            case 'calendar':
                calendarView.style.display = 'block';
                calendarBtn.classList.add('active');
                break;
            case 'students':
                studentsView.style.display = 'block';
                studentsBtn.classList.add('active');
                break;
        }
    }
    
    function toggleTheme() {
        isDarkMode = !isDarkMode;
        const body = document.body;
        const themeBtn = document.getElementById('themeToggle');
        
        if (isDarkMode) {
            body.classList.add('dark-mode');
            themeBtn.innerHTML = '<i class="fas fa-sun me-1"></i>Modo Claro';
        } else {
            body.classList.remove('dark-mode');
            themeBtn.innerHTML = '<i class="fas fa-moon me-1"></i>Modo Oscuro';
        }
    }
    
    function handleTeacherSearch(e) {
        const searchTerm = e.target.value.toLowerCase();
        const classCells = document.querySelectorAll('.class-cell');
        
        classCells.forEach(cell => {
            const subject = cell.dataset.subject?.toLowerCase() || '';
            const group = cell.dataset.group?.toLowerCase() || '';
            const day = cell.dataset.day?.toLowerCase() || '';
            
            const matches = subject.includes(searchTerm) || 
                           group.includes(searchTerm) || 
                           day.includes(searchTerm);
            
            if (searchTerm === '' || matches) {
                cell.style.display = '';
                cell.classList.remove('filtered-out');
            } else {
                cell.classList.add('filtered-out');
            }
        });
    }
    
    function handleSubjectFilter(e) {
        const selectedSubject = e.target.value;
        const classCells = document.querySelectorAll('.class-cell');
        
        classCells.forEach(cell => {
            const cellSubject = cell.dataset.subject;
            
            if (selectedSubject === '' || cellSubject === selectedSubject) {
                cell.style.display = '';
                cell.classList.remove('subject-filtered');
            } else {
                cell.classList.add('subject-filtered');
            }
        });
    }
    
    function handleDayFilter(e) {
        const selectedDay = e.target.value;
        const classCells = document.querySelectorAll('.class-cell');
        
        classCells.forEach(cell => {
            const cellDay = cell.dataset.day;
            
            if (selectedDay === '' || cellDay === selectedDay) {
                cell.style.display = '';
                cell.classList.remove('day-filtered');
            } else {
                cell.classList.add('day-filtered');
            }
        });
    }
    
    function handleTeacherPrint() {
        let printContents = '';
        let title = '';
        
        switch(currentView) {
            case 'table':
                printContents = document.getElementById('horarioTable').innerHTML;
                title = 'Mi Horario de Clases - Docente';
                break;
            case 'calendar':
                printContents = document.getElementById('horarioCalendar').innerHTML;
                title = 'Mi Agenda Semanal - Docente';
                break;
            case 'students':
                printContents = document.getElementById('estudiantesView').innerHTML;
                title = 'Mis Estudiantes por Grupo';
                break;
        }
        
        const originalContents = document.body.innerHTML;
        
        document.body.innerHTML = `
            <div class="print-container">
                <h2 class="text-center mb-4">${title}</h2>
                ${printContents}
                <div class="text-center mt-4">
                    <p>Generado el: ${new Date().toLocaleDateString()}</p>
                </div>
            </div>
        `;
        
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload();
    }
</script>
@endpush

<style>
    /* Estilos específicos para vista de docente */
    .bg-gradient-success {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
    }
    
    .class-card-teacher {
        transition: all 0.3s ease;
        background: linear-gradient(145deg, #f8f9fa, #e9ecef);
        border: 1px solid #dee2e6;
        cursor: pointer;
        border-left: 4px solid #198754;
    }
    
    .class-card-teacher:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.15);
        background: linear-gradient(145deg, #ffffff, #f1f3f5);
        border-left-color: #0d6efd;
    }
    
    .calendar-event-teacher {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .calendar-event-teacher:hover {
        transform: translateX(5px);
        box-shadow: 0 2px 10px rgba(25, 135, 84, 0.15);
    }
    
    .students-list::-webkit-scrollbar {
        width: 6px;
    }
    
    .students-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .students-list::-webkit-scrollbar-thumb {
        background: #198754;
        border-radius: 3px;
    }
    
    .students-list::-webkit-scrollbar-thumb:hover {
        background: #146c43;
    }
    
    /* Efectos de filtrado para docente */
    .filtered-out, .subject-filtered, .day-filtered {
        opacity: 0.3;
        transform: scale(0.95);
        transition: all 0.3s ease;
    }
    
    /* Animación de pulso específica para docente */
    .pulse {
        animation: pulse-teacher 2s infinite;
    }
    
    @keyframes pulse-teacher {
        0% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(25, 135, 84, 0); }
        100% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }
    
    /* Elementos interactivos específicos del docente */
    .btn-group .btn.active {
        background-color: rgba(255,255,255,0.2);
        border-color: rgba(255,255,255,0.3);
    }
    
    /* Clock animation para docente */
    .clock-container {
        animation: tick-teacher 1s infinite;
    }
    
    @keyframes tick-teacher {
        0%, 50% { transform: scale(1); }
        25% { transform: scale(1.05); color: #198754; }
    }
    
    /* Modo oscuro para docente */
    body.dark-mode .class-card-teacher {
        background: linear-gradient(145deg, #2d2d2d, #1a1a1a);
        border-color: #555;
        border-left-color: #198754;
        color: #ffffff;
    }
    
    body.dark-mode .class-card-teacher:hover {
        background: linear-gradient(145deg, #3a3a3a, #2d2d2d);
        border-left-color: #20c997;
    }
    
    body.dark-mode .day-header.bg-success {
        background-color: #198754 !important;
    }
    
    body.dark-mode .calendar-event-teacher {
        background-color: #2d2d2d;
        border-color: #198754;
    }
    
    body.dark-mode .card.border-success {
        border-color: #198754 !important;
    }
    
    body.dark-mode .card.border-success .card-header.bg-success {
        background-color: #198754 !important;
    }
    
    /* Vista de estudiantes específica */
    .students-list .bg-light {
        background-color: #f8f9fa !important;
        transition: all 0.3s ease;
    }
    
    .students-list .bg-light:hover {
        background-color: #e9ecef !important;
        transform: translateX(5px);
    }
    
    body.dark-mode .students-list .bg-light {
        background-color: #2d2d2d !important;
        color: #ffffff;
    }
    
    body.dark-mode .students-list .bg-light:hover {
        background-color: #3a3a3a !important;
    }
    
    /* Responsive específico para docente */
    @media (max-width: 768px) {
        .btn-group {
            flex-wrap: wrap;
        }
        
        .btn-group .btn {
            flex: 1;
            min-width: 120px;
            margin-bottom: 0.25rem;
        }
        
        .students-list {
            max-height: 150px;
        }
    }
    
    /* Efectos de carga específicos */
    .placeholder-glow .placeholder {
        animation: placeholder-glow-teacher 2s ease-in-out infinite alternate;
    }
    
    @keyframes placeholder-glow-teacher {
        50% { opacity: 0.2; background-color: #198754; }
    }
    
    /* Impresión mejorada para docente */
    @media print {
        body * {
            visibility: hidden;
        }
        .print-container, .print-container * {
            visibility: visible;
        }
        .print-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .table {
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
        }
        .class-card-teacher {
            border: 1px solid #198754 !important;
            background: white !important;
            page-break-inside: avoid;
        }
        .calendar-event-teacher {
            border: 1px solid #198754 !important;
            background: white !important;
            page-break-inside: avoid;
        }
        .students-list {
            max-height: none !important;
            overflow: visible !important;
        }
    }
</style>
@endsection
