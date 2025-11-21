@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4" style="background: linear-gradient(135deg, #0d1b26 0%, #1e3c72 50%, #2a5298 100%); min-height: 100vh;">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="text-white fw-bold mb-1">
                        <i class="fas fa-graduation-cap me-2"></i>Mi Horario Académico
                    </h1>
                    <p class="text-white-50 mb-0">{{ auth()->user()->name }} • Vista de estudiante</p>
                </div>
                <div class="text-white">
                    <i class="far fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="card border-0 shadow-lg" style="border-radius: 20px;">
        <div class="card-body p-4">
            <!-- Controls Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary rounded-pill me-2" id="toggleView" data-view="table">
                            <i class="fas fa-table me-1"></i>Vista Tabla
                        </button>
                        <button type="button" class="btn btn-outline-primary rounded-pill me-2" id="toggleCalendar" data-view="calendar">
                            <i class="fas fa-calendar-week me-1"></i>Vista Calendario
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill" id="themeToggle">
                            <i class="fas fa-moon me-1"></i>Modo Oscuro
                        </button>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary rounded-pill" id="imprimirHorario">
                        <i class="fas fa-print me-1"></i>Imprimir
                    </button>
                </div>
            </div>
                    
                    <!-- Barra de controles dinámicos -->
                    <div class="row mt-3">
                        <div class="col-md-8">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-0" id="searchSchedule" 
                                       placeholder="Buscar asignatura, docente o día...">
                            </div>
                        </div>
                        <div class="col-md-4">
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

                    @if($horarios->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No tienes horarios asignados actualmente.
                        </div>
                    @else
                        <!-- Panel de información dinámica -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card border-info h-100">
                                    <div class="card-body text-center">
                                        <div class="d-flex align-items-center justify-content-center mb-2">
                                            <div class="clock-container me-3">
                                                <i class="fas fa-clock text-info fa-2x" id="currentTimeIcon"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0" id="currentTime">--:--</h5>
                                                <small class="text-muted" id="currentDate">--</small>
                                            </div>
                                        </div>
                                        <span class="badge bg-info" id="currentStatus">Verificando...</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card border-success h-100" id="nextClassCard">
                                    <div class="card-body">
                                        <h6 class="card-title text-success">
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
                            <div class="col-md-4">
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
                        </div>
                        <!-- Vista de Tabla -->
                        <div class="table-responsive" id="horarioTable" style="display: block;">
                            <table class="table table-bordered table-hover">
                                <thead class="table-primary">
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
                                    data-teacher="{{ $clase ? ($clase->docente->nombre . ' ' . $clase->docente->apellido) : '' }}">
                                    @if($clase)
                                        <div class="class-card p-3 rounded position-relative overflow-hidden" 
                                             data-bs-toggle="tooltip" 
                                             data-bs-placement="top"
                                             data-bs-html="true"
                                             data-bs-title="
                                                <strong>{{ $clase->asignatura->nombre_asignatura }}</strong><br>
                                                <i class='fas fa-user me-1'></i>{{ $clase->docente->nombre }} {{ $clase->docente->apellido }}<br>
                                                <i class='fas fa-clock me-1'></i>{{ date('g:i A', strtotime($clase->hora_inicio)) }} - {{ date('g:i A', strtotime($clase->hora_fin)) }}<br>
                                                <i class='fas fa-star me-1'></i>{{ $clase->asignatura->creditos ?? 0 }} créditos
                                             ">
                                            <div class="class-subject fw-bold text-primary">
                                                {{ $clase->asignatura->nombre_asignatura ?? 'Sin asignatura' }}
                                            </div>
                                            <div class="class-teacher small text-muted">
                                                <i class="fas fa-chalkboard-teacher me-1"></i>
                                                {{ $clase->docente->nombre ?? 'Sin docente' }} {{ $clase->docente->apellido ?? '' }}
                                            </div>
                                            <div class="class-time small text-success">
                                                <i class="far fa-clock me-1"></i>
                                                {{ date('g:i A', strtotime($clase->hora_inicio)) }} - {{ date('g:i A', strtotime($clase->hora_fin)) }}
                                            </div>
                                            @if($clase->asignatura->creditos)
                                                <div class="class-credits position-absolute top-0 end-0 me-2 mt-1">
                                                    <span class="badge bg-primary">{{ $clase->asignatura->creditos }}</span>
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
                                                <div class="day-header bg-primary text-white text-center py-2 rounded-top">
                                                    <h6 class="mb-0">{{ $dia }}</h6>
                                                    <small>{{ now()->startOfWeek()->addDays($loop->index)->format('d/m') }}</small>
                                                </div>
                                                <div class="day-content border border-top-0 rounded-bottom min-vh-50">
                                                    @php
                                                        $clasesDelDia = $horarios->where('dia', $dia)->sortBy('hora_inicio');
                                                    @endphp
                                                    @forelse($clasesDelDia as $clase)
                                                        <div class="calendar-event p-2 m-2 rounded shadow-sm bg-light border-start border-4 border-primary"
                                                             data-bs-toggle="tooltip"
                                                             data-bs-title="{{ $clase->asignatura->nombre_asignatura }} con {{ $clase->docente->nombre }} {{ $clase->docente->apellido }}">
                                                            <div class="fw-bold small text-primary">
                                                                {{ Str::limit($clase->asignatura->nombre_asignatura, 20) }}
                                                            </div>
                                                            <div class="text-muted small">
                                                                <i class="fas fa-clock me-1"></i>
                                                                {{ date('g:i A', strtotime($clase->hora_inicio)) }}
                                                            </div>
                                                            <div class="text-muted small">
                                                                <i class="fas fa-user me-1"></i>
                                                                {{ Str::limit($clase->docente->nombre . ' ' . $clase->docente->apellido, 15) }}
                                                            </div>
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

                    @endif

                    <!-- Resumen de Asignaturas -->
                    <div class="mt-4">
                        <h5><i class="fas fa-book me-2"></i>Resumen de Asignaturas</h5>
                        <div class="row">
                            @php
                                $asignaturasUnicas = $horarios->unique('asignatura_id')->map(function($item) use ($horarios) {
                                    $horas = $horarios->where('asignatura_id', $item->asignatura_id)
                                        ->groupBy('dia')
                                        ->map(function($clases) {
                                            return $clases->first()->hora_inicio . ' - ' . $clases->first()->hora_fin;
                                        });
                                    
                                    return [
                                        'nombre' => $item->asignatura->nombre_asignatura ?? 'Sin nombre',
                                        'docente' => ($item->docente->nombre ?? '') . ' ' . ($item->docente->apellido ?? ''),
                                        'dias_horas' => $horas,
                                        'creditos' => $item->asignatura->creditos ?? 0
                                    ];
                                });
                            @endphp

                            @foreach($asignaturasUnicas as $asignatura)
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">
                                                <i class="fas fa-book-open me-2"></i>{{ $asignatura['nombre'] }}
                                                <span class="badge bg-primary float-end">{{ $asignatura['creditos'] }} créditos</span>
                                            </h6>
                                            <p class="card-text">
                                                <i class="fas fa-chalkboard-teacher me-2"></i>
                                                <strong>Docente:</strong> {{ $asignatura['docente'] ?: 'No asignado' }}
                                            </p>
                                            <div class="schedule-info">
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
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Resumen de Créditos -->
                        @php
                            $totalCreditos = $asignaturasUnicas->sum('creditos');
                        @endphp
                        <div class="alert alert-info mt-3 mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Total de créditos matriculados:</strong> {{ $totalCreditos }}
                                </div>
                                <div>
                                    <span class="badge bg-{{ $totalCreditos >= 12 ? 'success' : 'warning' }}">
                                        {{ $totalCreditos >= 12 ? 'Carga académica completa' : 'Carga académica parcial' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Variables globales
    let currentView = 'table';
    let isDarkMode = false;
    let scheduleData = @json($horarios);
    
    document.addEventListener('DOMContentLoaded', function() {
        initializeScheduleApp();
    });
    
    function initializeScheduleApp() {
        initializeClock();
        initializeTooltips();
        setupEventListeners();
        updateTodayClasses();
        updateNextClass();
        setInterval(updateClock, 1000);
        setInterval(updateNextClass, 30000); // Actualizar cada 30 segundos
    }
    
    // Reloj en tiempo real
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
        
        // Mapear días en español
        const dayMap = {
            'lunes': 'Lunes',
            'martes': 'Martes', 
            'miércoles': 'Miércoles',
            'jueves': 'Jueves',
            'viernes': 'Viernes'
        };
        
        const mappedDay = dayMap[currentDay.toLowerCase()];
        
        // Buscar clase actual
        const currentClass = scheduleData.find(clase => {
            if (clase.dia !== mappedDay) return false;
            const startTime = clase.hora_inicio.substring(0, 5);
            const endTime = clase.hora_fin.substring(0, 5);
            return currentTime >= startTime && currentTime <= endTime;
        });
        
        const statusElement = document.getElementById('currentStatus');
        
        if (currentClass) {
            statusElement.textContent = 'En clase';
            statusElement.className = 'badge bg-success pulse';
        } else if (['lunes', 'martes', 'miércoles', 'jueves', 'viernes'].includes(currentDay.toLowerCase())) {
            statusElement.textContent = 'Día académico';
            statusElement.className = 'badge bg-warning text-dark';
        } else {
            statusElement.textContent = 'Fin de semana';
            statusElement.className = 'badge bg-info';
        }
    }
    
    // Próxima clase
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
                if (dayDiff < 0) dayDiff += 7; // Próxima semana
                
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
            nextClassElement.innerHTML = `
                <div class="fw-bold text-success">${nextClass.asignatura.nombre_asignatura}</div>
                <div class="small text-muted">
                    <i class="fas fa-calendar me-1"></i>${nextClass.dia}
                </div>
                <div class="small text-muted">
                    <i class="fas fa-clock me-1"></i>${convertTo12Hour(nextClass.hora_inicio)} - ${convertTo12Hour(nextClass.hora_fin)}
                </div>
                <div class="small text-primary">
                    <i class="fas fa-user me-1"></i>${nextClass.docente.nombre} ${nextClass.docente.apellido}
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
    
    // Clases de hoy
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
    
    // Tooltips
    function initializeTooltips() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Event listeners
    function setupEventListeners() {
        // Cambio de vista
        document.getElementById('toggleView').addEventListener('click', function() {
            switchView('table');
        });
        
        document.getElementById('toggleCalendar').addEventListener('click', function() {
            switchView('calendar');
        });
        
        // Modo oscuro
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
        
        // Búsqueda
        document.getElementById('searchSchedule').addEventListener('input', handleSearch);
        
        // Filtro por día
        document.getElementById('filterDay').addEventListener('change', handleDayFilter);
        
        // Imprimir
        document.getElementById('imprimirHorario').addEventListener('click', handlePrint);
    }
    
    function switchView(view) {
        currentView = view;
        
        const tableView = document.getElementById('horarioTable');
        const calendarView = document.getElementById('horarioCalendar');
        const toggleBtn = document.getElementById('toggleView');
        const calendarBtn = document.getElementById('toggleCalendar');
        
        if (view === 'table') {
            tableView.style.display = 'block';
            calendarView.style.display = 'none';
            toggleBtn.classList.add('active');
            calendarBtn.classList.remove('active');
        } else {
            tableView.style.display = 'none';
            calendarView.style.display = 'block';
            toggleBtn.classList.remove('active');
            calendarBtn.classList.add('active');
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
    
    function handleSearch(e) {
        const searchTerm = e.target.value.toLowerCase();
        const classCells = document.querySelectorAll('.class-cell');
        
        classCells.forEach(cell => {
            const subject = cell.dataset.subject?.toLowerCase() || '';
            const teacher = cell.dataset.teacher?.toLowerCase() || '';
            const day = cell.dataset.day?.toLowerCase() || '';
            
            const matches = subject.includes(searchTerm) || 
                           teacher.includes(searchTerm) || 
                           day.includes(searchTerm);
            
            if (searchTerm === '' || matches) {
                cell.style.display = '';
                cell.classList.remove('filtered-out');
            } else {
                cell.classList.add('filtered-out');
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
    
    function handlePrint() {
        const printContents = document.getElementById(currentView === 'table' ? 'horarioTable' : 'horarioCalendar').innerHTML;
        const originalContents = document.body.innerHTML;
        
        document.body.innerHTML = `
            <div class="print-container">
                <h2 class="text-center mb-4">Mi Horario de Clases</h2>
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
    /* Animaciones y transiciones */
    .class-card {
        transition: all 0.3s ease;
        background: linear-gradient(145deg, #f8f9fa, #e9ecef);
        border: 1px solid #dee2e6;
        cursor: pointer;
    }
    
    .class-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        background: linear-gradient(145deg, #ffffff, #f1f3f5);
    }
    
    .empty-slot {
        transition: all 0.3s ease;
        opacity: 0.6;
    }
    
    .empty-slot:hover {
        background-color: #f8f9fa;
        opacity: 1;
    }
    
    /* Efectos de filtrado */
    .filtered-out {
        opacity: 0.3;
        transform: scale(0.95);
        transition: all 0.3s ease;
    }
    
    .day-filtered {
        opacity: 0.2;
        transition: all 0.3s ease;
    }
    
    /* Animación de pulso */
    .pulse {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(25, 135, 84, 0); }
        100% { box-shadow: 0 0 0 0 rgba(25, 135, 84, 0); }
    }
    
    /* Gradiente para header */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    }
    
    /* Vista calendario */
    .day-column {
        height: 100%;
    }
    
    .calendar-event {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .calendar-event:hover {
        transform: translateX(5px);
        box-shadow: 0 2px 10px rgba(13, 110, 253, 0.15);
    }
    
    .min-vh-50 {
        min-height: 50vh;
    }
    
    /* Modo oscuro */
    body.dark-mode {
        background-color: #121212;
        color: #ffffff;
    }
    
    body.dark-mode .card {
        background-color: #1e1e1e;
        border-color: #333;
        color: #ffffff;
    }
    
    body.dark-mode .table {
        background-color: #1e1e1e;
        color: #ffffff;
    }
    
    body.dark-mode .table th {
        background-color: #333;
        border-color: #555;
    }
    
    body.dark-mode .table td {
        border-color: #555;
    }
    
    body.dark-mode .class-card {
        background: linear-gradient(145deg, #2d2d2d, #1a1a1a);
        border-color: #555;
        color: #ffffff;
    }
    
    body.dark-mode .class-card:hover {
        background: linear-gradient(145deg, #3a3a3a, #2d2d2d);
    }
    
    body.dark-mode .day-header {
        background-color: #0d6efd !important;
    }
    
    body.dark-mode .day-content {
        background-color: #1e1e1e;
        border-color: #333;
    }
    
    body.dark-mode .calendar-event {
        background-color: #2d2d2d;
        border-color: #0d6efd;
    }
    
    /* Elementos interactivos */
    .btn-group .btn.active {
        background-color: rgba(255,255,255,0.2);
        border-color: rgba(255,255,255,0.3);
    }
    
    /* Clock animation */
    .clock-container {
        animation: tick 1s infinite;
    }
    
    @keyframes tick {
        0%, 50% { transform: scale(1); }
        25% { transform: scale(1.05); }
    }
    
    /* Responsive improvements */
    @media (max-width: 768px) {
        .btn-group {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-group .btn {
            border-radius: 0.375rem !important;
            margin-bottom: 0.25rem;
        }
        
        .calendar-view .col-md-2 {
            margin-bottom: 1rem;
        }
    }
    
    /* Efectos de carga */
    .placeholder-glow .placeholder {
        animation: placeholder-glow 2s ease-in-out infinite alternate;
    }
    
    @keyframes placeholder-glow {
        50% { opacity: 0.2; }
    }
    
    /* Impresión */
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
        .class-card {
            border: 1px solid #333 !important;
            background: white !important;
        }
    }
</style>
@endsection
