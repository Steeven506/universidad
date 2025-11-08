@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>
                        {{ __('Horario de Clases') }}
                        @if(isset($horarios->first()->estudiante))
                            <span class="text-muted">| {{ $horarios->first()->estudiante->nombre }} {{ $horarios->first()->estudiante->apellido }}</span>
                        @endif
                    </h4>
                    <div>
                        <button class="btn btn-sm btn-outline-primary" id="imprimirHorario">
                            <i class="fas fa-print"></i> Imprimir
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($horarios->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            No tienes horarios asignados actualmente.
                        </div>
                    @else
                        <div class="table-responsive" id="horarioTable">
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
                                            return $item->hora_inicio . '-' . $item->hora_fin;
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
                                                        return $item->dia === $dia && 
                                                               $item->hora_inicio === $horaInicio;
                                                    });
                                                @endphp
                                                <td class="align-middle">
                                                    @if($clase)
                                                        <div class="p-2 bg-light rounded">
                                                            <div class="fw-bold">{{ $clase->asignatura->nombre_asignatura ?? 'Sin asignatura' }}</div>
                                                            <div class="small text-muted">
                                                                <i class="fas fa-chalkboard-teacher me-1"></i>
                                                                {{ $clase->docente->nombre ?? 'Sin docente' }} {{ $clase->docente->apellido ?? '' }}
                                                            </div>
                                                            <div class="small">
                                                                <i class="far fa-clock me-1"></i>
                                                                {{ date('g:i A', strtotime($clase->hora_inicio)) }} - {{ date('g:i A', strtotime($clase->hora_fin)) }}
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                            </tbody>
                        </table>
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
    document.getElementById('imprimirHorario').addEventListener('click', function() {
        const printContents = document.getElementById('horarioTable').innerHTML;
        const originalContents = document.body.innerHTML;
        
        document.body.innerHTML = `
            <h2 class="text-center mb-4">Mi Horario de Clases</h2>
            ${printContents}
            <div class="text-center mt-4">
                <p>Generado el: ${new Date().toLocaleDateString()}</p>
            </div>
        `;
        
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload();
    });
</script>
@endpush

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #horarioTable, #horarioTable * {
            visibility: visible;
        }
        #horarioTable {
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
    }
</style>
@endsection
