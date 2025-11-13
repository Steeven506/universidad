<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Horario extends Model
{
    protected $fillable = [
        'group_id',
        'docente_id',
        'asignatura_id',
        'estudiante_id', // Para casos especiales de horarios individuales
        'dia',
        'hora_inicio',
        'hora_fin'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i',
    ];

    /**
     * Validation rules for the horario.
     *
     * @return array
     */
    public static function rules()
    {
        return [
            'group_id' => 'required_without:estudiante_id|nullable|exists:groups,id',
            'estudiante_id' => 'required_without:group_id|nullable|exists:users,id',
            'docente_id' => 'required|exists:docentes,id',
            'asignatura_id' => [
                'required',
                'exists:asignaturas,id',
                function ($attribute, $value, $fail) {
                    // Verificar que el grupo no tenga ya esta asignatura
                    $exists = static::where('group_id', request('group_id'))
                        ->where('asignatura_id', $value)
                        ->exists();
                    
                    if ($exists) {
                        $asignatura = Asignatura::find($value);
                        $fail("El grupo ya tiene asignada la asignatura: " . ($asignatura->nombre_asignatura ?? $value));
                    }

                    // Verificar que el docente esté asignado para dictar esta asignatura
                    $docenteId = request('docente_id');
                    if ($docenteId && $value) {
                        $asignatura = Asignatura::find($value);
                        if ($asignatura && !$asignatura->docentes()->where('docente_id', $docenteId)->exists()) {
                            $docente = Docente::find($docenteId);
                            $docenteNombre = $docente ? $docente->nombre . ' ' . $docente->apellido : 'Este docente';
                            $fail("{$docenteNombre} no está asignado para dictar la asignatura: " . ($asignatura->nombre_asignatura ?? $value) . ". Por favor, asigna primero el docente a la asignatura.");
                        }
                    }
                },
            ],
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes',
            'hora_inicio' => [
                'required',
                'date_format:H:i',
                'before:hora_fin',
                function ($attribute, $value, $fail) {
                    // Asegurarse de que el valor de hora_fin esté presente en la solicitud
                    if (!request()->has('hora_fin')) {
                        $fail('La hora de finalización es requerida.');
                        return;
                    }

                    // Validar formato de hora
                    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
                        $fail('El formato de la hora de inicio no es válido. Use el formato HH:MM (ejemplo: 14:30).');
                        return;
                    }

                    // Validar que hora_fin sea posterior a hora_inicio
                    try {
                        $horaInicio = \Carbon\Carbon::createFromFormat('H:i', $value);
                        $horaFin = \Carbon\Carbon::createFromFormat('H:i', request('hora_fin'));
                        
                        if ($horaInicio->greaterThanOrEqualTo($horaFin)) {
                            $fail('La hora de inicio debe ser anterior a la hora de finalización.');
                            return;
                        }
                    } catch (\Exception $e) {
                        $fail('Formato de hora inválido. Use el formato HH:MM (ejemplo: 14:30)');
                        return;
                    }

                    $conflictInfo = self::getTimeConflictDetails(
                        request('group_id'),
                        request('docente_id'),
                        request('dia'),
                        $value,
                        request('hora_fin'),
                        null // No excluir ningún ID al crear
                    );
                    
                    if ($conflictInfo) {
                        $fail($conflictInfo['message']);
                    }
                },
            ],
            'hora_fin' => [
                'required',
                'date_format:H:i',
                'after:hora_inicio',
                function ($attribute, $value, $fail) {
                    // Validar formato de hora
                    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $value)) {
                        $fail('El formato de la hora de finalización no es válido. Use el formato HH:MM (ejemplo: 15:30).');
                    }
                },
            ],
        ];
    }

    /**
     * Get detailed information about time conflicts.
     *
     * @param int $groupId
     * @param int $docenteId
     * @param string $dia
     * @param string $horaInicio
     * @param string $horaFin
     * @param int|null $excludeId
     * @return array|null
     */
    public static function getTimeConflictDetails($groupId, $docenteId, $dia, $horaInicio, $horaFin, $excludeId = null)
    {
        // Convertir las horas a formato de tiempo para comparación
        $horaInicioTime = \Carbon\Carbon::createFromFormat('H:i', $horaInicio)->toTimeString();
        $horaFinTime = \Carbon\Carbon::createFromFormat('H:i', $horaFin)->toTimeString();

        $query = static::where('dia', $dia)
            ->where(function($q) use ($horaInicioTime, $horaFinTime) {
                $q->where(function($q) use ($horaInicioTime, $horaFinTime) {
                    // El nuevo evento comienza durante un evento existente
                    $q->whereRaw('? BETWEEN hora_inicio AND hora_fin', [$horaInicioTime])
                      ->orWhereRaw('? BETWEEN hora_inicio AND hora_fin', [$horaFinTime])
                      ->orWhere(function($q) use ($horaInicioTime, $horaFinTime) {
                          $q->where('hora_inicio', '>=', $horaInicioTime)
                            ->where('hora_fin', '<=', $horaFinTime);
                      });
                });
            });

        // Verificar conflictos para el grupo (no puede tener dos clases a la misma hora)
        $groupConflict = (clone $query)
            ->with(['asignatura', 'docente', 'group'])
            ->where('group_id', $groupId)
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            })
            ->first();

        if ($groupConflict) {
            $asignatura = $groupConflict->asignatura->nombre_asignatura ?? 'una asignatura';
            $docente = $groupConflict->docente 
                ? $groupConflict->docente->nombre . ' ' . $groupConflict->docente->apellido 
                : 'un docente';
            $grupo = $groupConflict->group->full_name ?? 'el grupo';
            
            return [
                'type' => 'group',
                'horario' => $groupConflict,
                'message' => "{$grupo} ya tiene clase de {$asignatura} con {$docente} el {$dia} de {$groupConflict->hora_inicio} a {$groupConflict->hora_fin}."
            ];
        }

        // Verificar conflictos para el docente (no puede tener dos asignaturas diferentes a la misma hora)
        $teacherConflict = (clone $query)
            ->with(['asignatura', 'group'])
            ->where('docente_id', $docenteId)
            ->where('asignatura_id', '!=', request('asignatura_id')) // Solo marcar conflicto si es una asignatura diferente
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            })
            ->first();

        if ($teacherConflict) {
            $asignatura = $teacherConflict->asignatura->nombre_asignatura ?? 'una asignatura';
            $grupo = $teacherConflict->group ? $teacherConflict->group->full_name : 'un grupo';
            
            return [
                'type' => 'docente',
                'horario' => $teacherConflict,
                'message' => "El docente ya tiene clase de {$asignatura} con {$grupo} programada el {$dia} de {$teacherConflict->hora_inicio} a {$teacherConflict->hora_fin}. No puede tener dos asignaturas diferentes al mismo tiempo."
            ];
        }

        // Si llegamos aquí, no hay conflictos
        return null;
    }

    /**
     * Check for time conflicts (legacy method for backwards compatibility).
     *
     * @param int $groupId
     * @param int $docenteId
     * @param string $dia
     * @param string $horaInicio
     * @param string $horaFin
     * @param int|null $excludeId
     * @return bool
     */
    public static function hasTimeConflict($groupId, $docenteId, $dia, $horaInicio, $horaFin, $excludeId = null)
    {
        return self::getTimeConflictDetails($groupId, $docenteId, $dia, $horaInicio, $horaFin, $excludeId) !== null;
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id', 'id');
    }

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'asignatura_id', 'id');
    }

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'estudiante_id', 'id');
    }
}
