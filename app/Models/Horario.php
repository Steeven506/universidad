<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Horario extends Model
{
    protected $fillable = [
        'estudiante_id',
        'docente_id',
        'asignatura_id',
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
            'estudiante_id' => 'required|exists:estudiantes,id',
            'docente_id' => 'required|exists:docentes,id',
            'asignatura_id' => [
                'required',
                'exists:asignaturas,id',
                function ($attribute, $value, $fail) {
                    $exists = static::where('estudiante_id', request('estudiante_id'))
                        ->where('asignatura_id', $value)
                        ->exists();
                    
                    if ($exists) {
                        $asignatura = Asignatura::find($value);
                        $fail("El estudiante ya tiene asignada la asignatura: " . ($asignatura->nombre_asignatura ?? $value));
                    }
                },
            ],
            'dia' => 'required|in:Lunes,Martes,Miércoles,Jueves,Viernes',
            'hora_inicio' => [
                'required',
                'date_format:H:i',
                'before:hora_fin',
                function ($attribute, $value, $fail) {
                    if (self::hasTimeConflict(
                        request('estudiante_id'),
                        request('docente_id'),
                        request('dia', $this->dia ?? null),
                        $value,
                        request('hora_fin', $this->hora_fin ?? null),
                        $this->id ?? null
                    )) {
                        $fail('El horario seleccionado tiene un conflicto con otro horario existente.');
                    }
                },
            ],
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ];
    }

    /**
     * Check for time conflicts.
     *
     * @param int $estudianteId
     * @param int $docenteId
     * @param string $dia
     * @param string $horaInicio
     * @param string $horaFin
     * @param int|null $excludeId
     * @return bool
     */
    public static function hasTimeConflict($estudianteId, $docenteId, $dia, $horaInicio, $horaFin, $excludeId = null)
    {
        $query = static::where('dia', $dia)
            ->where(function($q) use ($horaInicio, $horaFin) {
                $q->where(function($q) use ($horaInicio, $horaFin) {
                    // New event starts during an existing event
                    $q->where('hora_inicio', '<=', $horaInicio)
                      ->where('hora_fin', '>', $horaInicio);
                })->orWhere(function($q) use ($horaInicio, $horaFin) {
                    // New event ends during an existing event
                    $q->where('hora_inicio', '<', $horaFin)
                      ->where('hora_fin', '>=', $horaFin);
                })->orWhere(function($q) use ($horaInicio, $horaFin) {
                    // New event completely contains an existing event
                    $q->where('hora_inicio', '>=', $horaInicio)
                      ->where('hora_fin', '<=', $horaFin);
                });
            });

        // Check for student conflicts
        $studentConflict = (clone $query)
            ->where('estudiante_id', $estudianteId)
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            })
            ->exists();

        // Check for teacher conflicts
        $teacherConflict = (clone $query)
            ->where('docente_id', $docenteId)
            ->when($excludeId, function($q) use ($excludeId) {
                $q->where('id', '!=', $excludeId);
            })
            ->exists();

        return $studentConflict || $teacherConflict;
    }

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'estudiante_id', 'id');
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'docente_id', 'id');
    }

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class, 'asignatura_id', 'id');
    }
}
