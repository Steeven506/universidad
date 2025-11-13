@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning">
                    <i class="fas fa-calendar-edit"></i> Editar Horario
                </div>

                <div class="card-body">
                    <form action="{{ auth()->user()->isSecretaria() ? route('secretaria.horarios.update', $horario) : route('admin.horarios.update', $horario) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="group_id" class="form-label">Grupo *</label>
                                <select class="form-select @error('group_id') is-invalid @enderror" 
                                        id="group_id" name="group_id" required>
                                    <option value="">Seleccione un grupo</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" {{ old('group_id', $horario->group_id) == $group->id ? 'selected' : '' }}>
                                            {{ $group->full_name }} - Semestre {{ $group->semestre }} ({{ $group->estudiantes_count ?? 0 }} estudiantes)
                                        </option>
                                    @endforeach
                                </select>
                                @error('group_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                @if($horario->group)
                                    <div class="mt-2">
                                        <small class="text-info">
                                            <i class="fas fa-info-circle"></i>
                                            <strong>Grupo actual:</strong> {{ $horario->group->full_name }}
                                            ({{ $horario->group->estudiantes->count() }} estudiantes)
                                        </small>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="docente_id" class="form-label">Docente *</label>
                                <select class="form-select @error('docente_id') is-invalid @enderror" 
                                        id="docente_id" name="docente_id" required>
                                    <option value="">Seleccione un docente</option>
                                    @foreach($docentes as $docente)
                                        <option value="{{ $docente->id }}" 
                                            {{ old('docente_id', $horario->docente_id) == $docente->id ? 'selected' : '' }}>
                                            {{ $docente->nombre }} {{ $docente->apellido }} - {{ $docente->especialidad }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('docente_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="asignatura_id" class="form-label">Asignatura *</label>
                                <select class="form-select @error('asignatura_id') is-invalid @enderror" 
                                        id="asignatura_id" name="asignatura_id" required>
                                    <option value="">Seleccione una asignatura</option>
                                    @foreach($asignaturas as $asignatura)
                                        <option value="{{ $asignatura->id }}" 
                                                data-docentes="{{ $asignatura->docentes->pluck('id')->toJson() }}"
                                                {{ old('asignatura_id', $horario->asignatura_id) == $asignatura->id ? 'selected' : '' }}>
                                            {{ $asignatura->nombre_asignatura }} ({{ $asignatura->creditos }} créditos)
                                        </option>
                                    @endforeach
                                </select>
                                @error('asignatura_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="asignatura-warning" class="alert alert-warning mt-2" style="display: none;">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <span id="warning-message"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="dia" class="form-label">Día *</label>
                                <select class="form-select @error('dia') is-invalid @enderror" 
                                        id="dia" name="dia" required>
                                    <option value="">Seleccione un día</option>
                                    <option value="Lunes" {{ old('dia', $horario->dia) == 'Lunes' ? 'selected' : '' }}>Lunes</option>
                                    <option value="Martes" {{ old('dia', $horario->dia) == 'Martes' ? 'selected' : '' }}>Martes</option>
                                    <option value="Miércoles" {{ old('dia', $horario->dia) == 'Miércoles' ? 'selected' : '' }}>Miércoles</option>
                                    <option value="Jueves" {{ old('dia', $horario->dia) == 'Jueves' ? 'selected' : '' }}>Jueves</option>
                                    <option value="Viernes" {{ old('dia', $horario->dia) == 'Viernes' ? 'selected' : '' }}>Viernes</option>
                                    <option value="Sábado" {{ old('dia', $horario->dia) == 'Sábado' ? 'selected' : '' }}>Sábado</option>
                                </select>
                                @error('dia')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="hora_inicio" class="form-label">Hora de Inicio *</label>
                                <div class="row">
                                    <div class="col-8">
                                        <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                               id="hora_inicio" name="hora_inicio" value="{{ old('hora_inicio', $horario->hora_inicio) }}" required>
                                    </div>
                                    <div class="col-4">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light" id="inicio-ampm-display">--</span>
                                        </div>
                                    </div>
                                </div>
                                @error('hora_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">Formato 12 horas: <span id="inicio-12h">--</span></small>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="hora_fin" class="form-label">Hora de Fin *</label>
                                <div class="row">
                                    <div class="col-8">
                                        <input type="time" class="form-control @error('hora_fin') is-invalid @enderror" 
                                               id="hora_fin" name="hora_fin" value="{{ old('hora_fin', $horario->hora_fin) }}" required>
                                    </div>
                                    <div class="col-4">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light" id="fin-ampm-display">--</span>
                                        </div>
                                    </div>
                                </div>
                                @error('hora_fin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">
                                    <small class="text-muted">Formato 12 horas: <span id="fin-12h">--</span></small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sección opcional para estudiante individual -->
                        <div class="mb-3">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    <strong>Asignación Individual (Opcional)</strong>
                                </div>
                                <div class="card-body">
                                    <p class="small text-muted mb-3">
                                        <i class="fas fa-info-circle"></i> 
                                        Normalmente los horarios se asignan a grupos completos. Solo usa esta opción para casos especiales de estudiantes individuales.
                                    </p>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="estudiante_id" class="form-label">Estudiante Individual (Solo si no hay grupo)</label>
                                            <select class="form-select @error('estudiante_id') is-invalid @enderror" 
                                                    id="estudiante_id" name="estudiante_id">
                                                <option value="">No asignar estudiante individual</option>
                                                @foreach($estudiantes as $estudiante)
                                                    <option value="{{ $estudiante->id }}" 
                                                        {{ old('estudiante_id', $horario->estudiante_id) == $estudiante->id ? 'selected' : '' }}>
                                                        {{ $estudiante->name }} - {{ $estudiante->email }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('estudiante_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            
                                            @if($horario->estudiante)
                                                <div class="mt-2">
                                                    <small class="text-warning">
                                                        <i class="fas fa-user"></i>
                                                        <strong>Estudiante actual:</strong> {{ $horario->estudiante->name }}
                                                    </small>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="alert alert-info">
                                                <small>
                                                    <i class="fas fa-lightbulb"></i>
                                                    <strong>Nota:</strong> Si seleccionas tanto un grupo como un estudiante individual, 
                                                    el grupo tendrá prioridad. Normalmente solo debes usar una de las dos opciones.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alert para mostrar posibles conflictos de horario -->
                        <div id="schedule-conflict-alert" class="alert alert-warning" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>¡Atención!</strong> <span id="conflict-message"></span>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ auth()->user()->isSecretaria() ? route('secretaria.horarios.index') : route('admin.horarios.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Actualizar Horario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Función para convertir hora 24h a 12h
    function convertTo12Hour(time24) {
        if (!time24) return '--';
        
        const [hours, minutes] = time24.split(':');
        const hour = parseInt(hours);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 || 12;
        
        return `${hour12}:${minutes} ${ampm}`;
    }
    
    // Función para detectar conflictos de horario comunes
    function checkScheduleConflicts(startTime, endTime, day) {
        if (!startTime || !endTime || !day) return null;
        
        const start = parseInt(startTime.split(':')[0]);
        const end = parseInt(endTime.split(':')[0]);
        
        // Horarios de almuerzo típicos (12:00 PM - 2:00 PM)
        if ((start >= 12 && start < 14) || (end > 12 && end <= 14)) {
            return {
                type: 'lunch',
                message: 'Esta clase coincide con la hora típica de almuerzo (12:00 PM - 2:00 PM). Considera si es apropiado para los estudiantes.'
            };
        }
        
        // Clases muy temprano (antes de 7:00 AM)
        if (start < 7) {
            return {
                type: 'early',
                message: 'Esta clase es muy temprano (antes de 7:00 AM). Puede ser difícil para los estudiantes asistir.'
            };
        }
        
        // Clases muy tarde (después de 8:00 PM)
        if (start >= 20) {
            return {
                type: 'late',
                message: 'Esta clase es muy tarde (después de 8:00 PM). Considera la seguridad y comodidad de los estudiantes.'
            };
        }
        
        // Duración muy larga (más de 4 horas)
        if (end - start > 4) {
            return {
                type: 'long',
                message: 'Esta clase dura más de 4 horas. Considera dividirla en sesiones más cortas.'
            };
        }
        
        return null;
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Referencias a elementos AM/PM
        const horaInicioInput = document.getElementById('hora_inicio');
        const horaFinInput = document.getElementById('hora_fin');
        const inicioAmpmDisplay = document.getElementById('inicio-ampm-display');
        const finAmpmDisplay = document.getElementById('fin-ampm-display');
        const inicio12h = document.getElementById('inicio-12h');
        const fin12h = document.getElementById('fin-12h');
        const diaSelect = document.getElementById('dia');
        const scheduleAlert = document.getElementById('schedule-conflict-alert');
        const conflictMessage = document.getElementById('conflict-message');
        
        // Función para actualizar displays AM/PM
        function updateTimeDisplays() {
            const startTime = horaInicioInput.value;
            const endTime = horaFinInput.value;
            const day = diaSelect.value;
            
            if (startTime) {
                const converted12h = convertTo12Hour(startTime);
                const [time, ampm] = converted12h.split(' ');
                inicioAmpmDisplay.textContent = ampm || '--';
                inicio12h.textContent = converted12h;
                
                // Estilo visual para AM/PM
                if (ampm === 'AM') {
                    inicioAmpmDisplay.className = 'input-group-text bg-info text-white';
                } else if (ampm === 'PM') {
                    inicioAmpmDisplay.className = 'input-group-text bg-warning text-dark';
                }
            } else {
                inicioAmpmDisplay.textContent = '--';
                inicioAmpmDisplay.className = 'input-group-text bg-light';
                inicio12h.textContent = '--';
            }
            
            if (endTime) {
                const converted12h = convertTo12Hour(endTime);
                const [time, ampm] = converted12h.split(' ');
                finAmpmDisplay.textContent = ampm || '--';
                fin12h.textContent = converted12h;
                
                // Estilo visual para AM/PM
                if (ampm === 'AM') {
                    finAmpmDisplay.className = 'input-group-text bg-info text-white';
                } else if (ampm === 'PM') {
                    finAmpmDisplay.className = 'input-group-text bg-warning text-dark';
                }
            } else {
                finAmpmDisplay.textContent = '--';
                finAmpmDisplay.className = 'input-group-text bg-light';
                fin12h.textContent = '--';
            }
            
            // Verificar conflictos de horario
            const conflict = checkScheduleConflicts(startTime, endTime, day);
            if (conflict) {
                scheduleAlert.style.display = 'block';
                conflictMessage.textContent = conflict.message;
                scheduleAlert.className = `alert alert-${conflict.type === 'lunch' ? 'info' : 'warning'}`;
            } else {
                scheduleAlert.style.display = 'none';
            }
        }
        
        // Event listeners para actualizar displays
        if (horaInicioInput) horaInicioInput.addEventListener('change', updateTimeDisplays);
        if (horaFinInput) horaFinInput.addEventListener('change', updateTimeDisplays);
        if (diaSelect) diaSelect.addEventListener('change', updateTimeDisplays);
        
        // Inicializar displays con valores actuales
        updateTimeDisplays();

        // Validación de docente-asignatura (solo advertencia)
        const docenteSelect = document.getElementById('docente_id');
        const asignaturaSelect = document.getElementById('asignatura_id');
        const warning = document.getElementById('asignatura-warning');
        
        function validarAsignacion() {
            if (!docenteSelect || !asignaturaSelect || !warning) return;
            
            const docenteId = docenteSelect.value;
            const asignaturaId = asignaturaSelect.value;
            
            if (docenteId && asignaturaId) {
                const selectedOption = asignaturaSelect.options[asignaturaSelect.selectedIndex];
                const docentesAttr = selectedOption.getAttribute('data-docentes');
                
                if (docentesAttr) {
                    try {
                        const docentesPermitidos = JSON.parse(docentesAttr);
                        
                        if (!docentesPermitidos.includes(parseInt(docenteId))) {
                            const docenteNombre = docenteSelect.options[docenteSelect.selectedIndex].text.split(' - ')[0];
                            const asignaturaNombre = selectedOption.text.split(' (')[0];
                            
                            warning.style.display = 'block';
                            document.getElementById('warning-message').innerHTML = 
                                '<strong>⚠️ Advertencia:</strong> ' + docenteNombre + ' no está asignado para dictar ' + asignaturaNombre + '. ' +
                                '<br><small>Si continúas, el sistema validará esta asignación.</small>';
                        } else {
                            warning.style.display = 'none';
                        }
                    } catch (e) {
                        console.error('Error:', e);
                        warning.style.display = 'none';
                    }
                } else {
                    warning.style.display = 'none';
                }
            } else {
                warning.style.display = 'none';
            }
        }
        
        if (docenteSelect) docenteSelect.addEventListener('change', validarAsignacion);
        if (asignaturaSelect) asignaturaSelect.addEventListener('change', validarAsignacion);
        
        // Validar inicialmente
        validarAsignacion();
    });
</script>
@endpush

@endsection
