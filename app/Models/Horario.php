<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Horario extends Model
{
    // protected $table = 'horarios';
    // protected $primaryKey = 'id';
    protected $fillable = [
        'estudiante_id',
        'docente_id',
        'asignatura_id',
        'dia',
        'hora_inicio',
        'hora_fin'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'estudiante_id ', 'id');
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
